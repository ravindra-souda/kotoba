FROM dunglas/frankenphp:1.14.2-php8.5.14-alpine@sha256:3db26f7b7f3de56365789f71444c63d6d8b334f22bf20cde3e1db7db486c3d88 \
  AS base

RUN install-php-extensions mongodb-2.5.11 intl
WORKDIR /app

# running as a non-root user
ENV APP_USER=kotoba
RUN adduser -D ${APP_USER}

# remove capability to bind the web server on privileged ports (80 and 443)
RUN setcap -r /usr/local/bin/frankenphp

RUN chown -R ${APP_USER}:${APP_USER} /config/caddy /data/caddy

ENV SERVER_NAME=:8080
EXPOSE 8080

# dev: Get Composer, Git, Phive and ends here
FROM base AS dev
COPY --from=composer:2.11 /usr/bin/composer /usr/bin/composer
ENV COMPOSER_HOME=/home/${APP_USER}/.composer
RUN apk add --no-cache unzip git gnupg

RUN wget -O phive.phar "https://phar.io/releases/phive.phar" \
  && wget -O phive.phar.asc "https://phar.io/releases/phive.phar.asc" \
  && gpg --keyserver hkps://keys.openpgp.org --recv-keys 0x6AF725270AB81E04D79442549D8A98B29B2D5D79 \
  && gpg --verify phive.phar.asc phive.phar \
  && rm phive.phar.asc \
  && chmod +x phive.phar \
  && mv phive.phar /usr/bin/phive

RUN --mount=type=bind,from=ghcr.io/php/pie:bin,source=/pie,target=/usr/local/bin/pie \
  pie install phpstan/turbo:2.4.1

USER ${APP_USER}

# vendor: Used for prod, get dependencies without any dev tools or scripts
FROM base AS vendor
COPY --from=composer:2.11 /usr/bin/composer /usr/bin/composer
RUN apk add --no-cache unzip git

RUN chown ${APP_USER}:${APP_USER} /app
COPY composer.json composer.lock ./

USER ${APP_USER}
RUN composer install --no-dev --no-scripts --no-autoloader

COPY --chown=${APP_USER}:${APP_USER} . .
RUN composer dump-autoload --no-dev --optimize

# prod: Without Composer or Git, only dependencies are copied
FROM base AS prod
COPY --from=vendor /app /app
USER ${APP_USER}
