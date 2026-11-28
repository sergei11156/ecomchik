# Ecomchik

Symfony application running with PHP-FPM, Nginx, and PostgreSQL in Docker.

## Requirements

- Docker with Docker Compose
- Make

## Development

After cloning the repository, copy the environment defaults and start the application:

```sh
cp .env.example .env
make setup
```

`make setup` builds and starts the containers, installs Composer dependencies into `app/vendor`, and prints the application URL. The default URL is <http://localhost:8080/>. Until an application route is added, Symfony may return a 404 at `/`.

For subsequent starts and common tasks:

```sh
make up                 # Build and start the services
make down               # Stop and remove containers, keeping database data
make logs               # Follow service logs
make shell              # Open a shell in the PHP container
make composer-install   # Install or update dependencies from composer.lock
make help               # List all Make targets
```

The dev PHP image includes Xdebug. It connects to `host.docker.internal` on port `9003` when triggered, for example with `?XDEBUG_TRIGGER=1`. Map the local `app` directory to `/app` in your debugger.

## Configuration

The root `.env` configures the host ports and PostgreSQL credentials:

| Variable | Purpose |
| --- | --- |
| `HOST_PORT` | Host port for Nginx |
| `POSTGRES_PORT` | Host port for PostgreSQL in development |
| `POSTGRES_DB` | PostgreSQL database name |
| `POSTGRES_USER` | PostgreSQL user |
| `POSTGRES_PASSWORD` | PostgreSQL password |

Change the example password for production. The same credentials are also interpolated into a database URL; use URL-safe letters and digits for these values, because special URL characters require separate encoding. PostgreSQL initializes credentials when its data volume is first created; changing `.env` does not change credentials in an existing database.

To run separate checkouts simultaneously, use distinct Compose project names and host ports:

```sh
COMPOSE_PROJECT_NAME=ecomchik-two HOST_PORT=8082 POSTGRES_PORT=5433 make setup
```

Use the same `COMPOSE_PROJECT_NAME` for subsequent commands targeting that checkout. Project names separate containers, networks, and volumes.

## Production images

Build and start the production configuration:

```sh
make prod-build
HOST_PORT=8081 make prod-up
```

The build creates the production PHP image first and copies its public files into the Nginx image. The production PHP image excludes Xdebug and Composer development dependencies. Production and development use separate Compose projects by default. Set a distinct `COMPOSE_PROJECT_NAME` when running multiple production instances; use it for both build and start commands.

```sh
make prod-logs  # Follow production logs
make prod-down  # Stop production containers, keeping database data
```

Use the same `HOST_PORT` when running production commands if it differs from `.env`. Set real production secrets through the deployment environment; the example values are for local use.

## Database migrations

PostgreSQL data persists in a named Docker volume when containers are stopped or recreated. Doctrine migrations can be applied from the running development PHP container:

```sh
docker compose exec php-fpm php bin/console doctrine:migrations:migrate --no-interaction
```

For production, run migrations as a separate deployment step using the production Compose configuration and the same project name and environment as the running services:

```sh
COMPOSE_PROJECT_NAME=ecomchik-prod docker compose -f compose.yaml -f compose.prod.yaml \
  exec php-fpm php bin/console doctrine:migrations:migrate --no-interaction
```
