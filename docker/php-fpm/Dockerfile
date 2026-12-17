FROM mlocati/php-extension-installer:2.13.4 AS extension_installer

FROM php:8.5.13-fpm AS base

RUN --mount=type=bind,from=extension_installer,source=/usr/bin/install-php-extensions,target=/usr/local/bin/install-php-extensions \
    install-php-extensions pdo_pgsql zip

WORKDIR /app

COPY docker/php-fpm/conf.d/app.ini /usr/local/etc/php/conf.d/app.ini
COPY docker/php-fpm/php-fpm.conf /usr/local/etc/php-fpm.conf

COPY --from=composer:2.11.3 /usr/bin/composer /usr/bin/composer

FROM base AS dev

RUN --mount=type=bind,from=extension_installer,source=/usr/bin/install-php-extensions,target=/usr/local/bin/install-php-extensions \
    install-php-extensions xdebug mbstring sockets

COPY docker/php-fpm/conf.d/xdebug.ini /usr/local/etc/php/conf.d/zz-xdebug.ini

FROM base AS prod

ENV APP_ENV=prod

COPY app/composer.json app/composer.lock app/symfony.lock ./

RUN composer install --no-dev --no-interaction --no-scripts --no-autoloader

COPY app/ ./

RUN composer dump-autoload --no-dev --optimize --no-interaction \
    && composer run-script post-install-cmd --no-dev --no-interaction \
    && php bin/console asset-map:compile \
    && chown -R www-data:www-data var
