FROM nginx:1.31.10-alpine AS base

FROM base AS dev

FROM base AS prod

COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY --from=app /app/public /app/public
