.DEFAULT_GOAL := help

DEV_COMPOSE := docker compose
export DEV_UID := $(shell id -u)
export DEV_GID := $(shell id -g)
PROD_PROJECT_NAME := $(if $(COMPOSE_PROJECT_NAME),$(COMPOSE_PROJECT_NAME),$(shell basename "$(CURDIR)" | tr '[:upper:]' '[:lower:]' | sed 's/[^a-z0-9_-]//g; s/^[^a-z0-9]*//')-prod)
PROD_COMPOSE := COMPOSE_PROJECT_NAME=$(PROD_PROJECT_NAME) docker compose -f compose.yaml -f compose.prod.yaml

.PHONY: help setup up down logs shell composer-install prod-build prod-up prod-down prod-logs

help:
	@printf '%s\n' \
		'make setup             Build and start dev, then install dependencies' \
		'make up                Build and start dev services' \
		'make down              Stop dev services (keep database data)' \
		'make logs              Follow dev logs' \
		'make shell             Open a shell in the dev PHP container' \
		'make composer-install  Install dev Composer dependencies' \
		'make prod-build        Build production PHP and Nginx images' \
		'make prod-up           Start production services' \
		'make prod-down         Stop production services (keep database data)' \
		'make prod-logs         Follow production logs'

setup:
	$(DEV_COMPOSE) up -d --build
	$(MAKE) composer-install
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

prod-build:
	$(PROD_COMPOSE) build

prod-up:
	$(PROD_COMPOSE) up -d
	@address=$$($(PROD_COMPOSE) port nginx 80) || exit $$?; port=$${address##*:}; printf 'Application URL: http://localhost:%s/\n' "$$port"

prod-down:
	$(PROD_COMPOSE) down

prod-logs:
	$(PROD_COMPOSE) logs -f
