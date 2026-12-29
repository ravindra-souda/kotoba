#!/usr/bin/env sh
CS_FIXER_KEY=E82B2FB314E9906E
CAPTAIN_HOOK_KEY=661E97400F658E25
PHPUNIT_KEY=4AA394086372C20A
PHPSTAN_KEY=51C67305FFC2E5C0

docker compose up -d --build
docker compose exec app phive install --trust-gpg-keys $CS_FIXER_KEY,$CAPTAIN_HOOK_KEY,$PHPUNIT_KEY,$PHPSTAN_KEY
docker compose exec app composer i
