ARG PHP_IMAGE=ecomchik-php-fpm:prod
FROM ${PHP_IMAGE} AS app

FROM nginx:alpine

COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY --from=app /app/public /app/public
