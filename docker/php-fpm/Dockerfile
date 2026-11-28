ARG PHP_FPM_VERSION=8.6-fpm
FROM php:${PHP_FPM_VERSION} AS base

RUN --mount=type=bind,from=mlocati/php-extension-installer:2,source=/usr/bin/install-php-extensions,target=/usr/local/bin/install-php-extensions \
    install-php-extensions pdo_pgsql zip

WORKDIR /app

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

FROM base AS dev

COPY app/ ./

RUN composer install --no-interaction

FROM base AS prod
ENV APP_ENV=prod

COPY app/ ./

RUN composer install --no-dev --no-interaction --optimize-autoloader
