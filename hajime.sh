#!/usr/bin/env sh
CS_FIXER_KEY=E82B2FB314E9906E

docker compose up -d --build
docker compose exec app composer i
docker compose exec app phive install --trust-gpg-keys $CS_FIXER_KEY
