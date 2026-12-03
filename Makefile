.DEFAULT_GOAL := help

DEV_COMPOSE := docker compose
export DEV_UID := $(shell id -u)
export DEV_GID := $(shell id -g)
export TEST_FILTER
PROD_PROJECT_NAME := $(if $(COMPOSE_PROJECT_NAME),$(COMPOSE_PROJECT_NAME),$(shell basename "$(CURDIR)" | tr '[:upper:]' '[:lower:]' | sed 's/[^a-z0-9_-]//g; s/^[^a-z0-9]*//')-prod)
PROD_COMPOSE := COMPOSE_PROJECT_NAME=$(PROD_PROJECT_NAME) docker compose -f compose.yaml -f compose.prod.yaml

.PHONY: help setup up down logs shell composer-install test-unit check coverage prod-build prod-up prod-down prod-logs

help:
	@printf '%s\n' \
		'make setup             Start dev, install dependencies, and apply migrations' \
		'make up                Build and start dev services' \
		'make down              Stop dev services (keep database data)' \
		'make logs              Follow dev logs' \
		'make shell             Open a shell in the dev PHP container' \
		'make composer-install  Install dev Composer dependencies' \
		'make test-unit         Run Domain, Application and API tests without PostgreSQL' \
		'make check             Check migrations, container and PHPUnit in a temporary database' \
		'make coverage          Run checks and report Product line coverage' \
		'make prod-build        Build production PHP and Nginx images' \
		'make prod-up           Apply migrations and start production services' \
		'make prod-down         Stop production services (keep database data)' \
		'make prod-logs         Follow production logs'

setup:
	$(DEV_COMPOSE) up -d --build database php-fpm
	$(MAKE) composer-install
	$(DEV_COMPOSE) exec -T php-fpm php bin/console doctrine:migrations:migrate --no-interaction
	$(DEV_COMPOSE) up -d --build nginx
	@address=$$($(DEV_COMPOSE) port nginx 80) || exit $$?; port=$${address##*:}; printf 'Application URL: http://localhost:%s/\n' "$$port"

up:
	$(DEV_COMPOSE) up -d --build
	@address=$$($(DEV_COMPOSE) port nginx 80) || exit $$?; port=$${address##*:}; printf 'Application URL: http://localhost:%s/\n' "$$port"

down:
	$(DEV_COMPOSE) down

logs:
	$(DEV_COMPOSE) logs -f

shell:
	$(DEV_COMPOSE) exec php-fpm sh

composer-install:
	$(DEV_COMPOSE) exec -T php-fpm composer install --no-interaction

test-unit:
	@set -eu; \
		if [ -n "$${TEST_FILTER:-}" ]; then set -- --filter "$$TEST_FILTER"; fi; \
		$(DEV_COMPOSE) run --rm --no-deps -T -e APP_ENV=test php-fpm \
			vendor/bin/phpunit --testsuite domain,application,api "$$@"

check coverage:
	$(DEV_COMPOSE) up -d --wait database php-fpm
	$(MAKE) composer-install
	@set -eu; \
		test_token=_check_$$(date -u +%Y%m%d%H%M%S)_$$$$; \
		$(DEV_COMPOSE) exec -T database sh -ec 'createdb -U "$$POSTGRES_USER" "$${POSTGRES_DB}_test$$1"' sh "$$test_token"; \
		cleanup() { $(DEV_COMPOSE) exec -T database sh -ec 'dropdb -U "$$POSTGRES_USER" "$${POSTGRES_DB}_test$$1"' sh "$$test_token"; }; \
		trap cleanup EXIT; \
		$(DEV_COMPOSE) exec -T -e APP_ENV=test -e TEST_TOKEN="$$test_token" \
			-e XDEBUG_MODE=$(if $(filter coverage,$@),coverage,off) php-fpm sh -ec '\
				php bin/console doctrine:migrations:migrate --no-interaction; \
				php bin/console doctrine:schema:validate --no-interaction; \
				php bin/console lint:container; \
				vendor/bin/phpunit "$$@"; \
				php bin/console doctrine:migrations:migrate first --no-interaction' \
			sh $(if $(filter coverage,$@),--coverage-text)

prod-build:
	$(PROD_COMPOSE) build

prod-up:
	$(PROD_COMPOSE) stop nginx
	$(PROD_COMPOSE) up -d database php-fpm
	$(PROD_COMPOSE) exec -T php-fpm php bin/console doctrine:migrations:migrate --no-interaction
	$(PROD_COMPOSE) up -d nginx
	@address=$$($(PROD_COMPOSE) port nginx 80) || exit $$?; port=$${address##*:}; printf 'Application URL: http://localhost:%s/\n' "$$port"

prod-down:
	$(PROD_COMPOSE) down

prod-logs:
	$(PROD_COMPOSE) logs -f
