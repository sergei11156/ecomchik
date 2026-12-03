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

`make setup` builds and starts the containers, installs Composer dependencies into `app/vendor`, applies database migrations, and prints the application URL. The default URL is <http://localhost:8080/>. Until an application route is added, Symfony may return a 404 at `/`.

Make runs development PHP-FPM and Composer with your host UID and GID, so they can both write to the mounted application directory. If you run `docker compose up` directly, set `DEV_UID=$(id -u)` and `DEV_GID=$(id -g)` in its environment; otherwise Compose defaults to `1000:1000`. If an earlier setup created root-owned files on Linux, restore ownership once with `sudo chown -R "$(id -u):$(id -g)" app/vendor app/var` before running `make setup` again.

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
| `MAILPIT_SMTP_PORT` | Host port for the Mailpit SMTP server in development (default: 1025) |
| `MAILPIT_HTTP_PORT` | Host port for the Mailpit web interface in development (default: 8025) |
| `POSTGRES_DB` | PostgreSQL database name |
| `POSTGRES_USER` | PostgreSQL user |
| `POSTGRES_PASSWORD` | PostgreSQL password |

Change the example password for production. The same credentials are also interpolated into a database URL; use URL-safe letters and digits for these values, because special URL characters require separate encoding. PostgreSQL initializes credentials when its data volume is first created; changing `.env` does not change credentials in an existing database.

To run separate checkouts simultaneously, use distinct Compose project names and host ports:

```sh
COMPOSE_PROJECT_NAME=ecomchik-two HOST_PORT=8082 POSTGRES_PORT=5433 MAILPIT_SMTP_PORT=1026 MAILPIT_HTTP_PORT=8026 make setup
```

Use the same `COMPOSE_PROJECT_NAME` for subsequent commands targeting that checkout. Project names separate containers, networks, and volumes.

## Production images

Build and start the production configuration:

```sh
make prod-build
HOST_PORT=8081 make prod-up
```

The build creates the production PHP image first and copies its public files into the Nginx image. The production PHP image excludes Xdebug and Composer development dependencies. `make prod-up` stops Nginx, starts the database and PHP, applies migrations once, and starts Nginx only after they succeed. This causes a brief interruption when redeploying; if migrations fail, Nginx remains stopped. Production and development use separate Compose projects by default. Set a distinct `COMPOSE_PROJECT_NAME` when running multiple production instances; use it for both build and start commands.

```sh
make prod-logs  # Follow production logs
make prod-down  # Stop production containers, keeping database data
```

Use the same `HOST_PORT` when running production commands if it differs from `.env`. Set real production secrets through the deployment environment; the example values are for local use.

## Demo product fixtures

After applying migrations, load the demo products when you need them:

```bash
docker compose exec -T php-fpm php bin/console doctrine:fixtures:load --env=dev --append --no-interaction
```

Use `--env=test` to load them into the migrated test database. Keep `--append` to preserve existing data. Demo products use fixed IDs, so rerunning the command skips previously loaded demo products. Products may share a name.

## Database migrations

Product uses a single initial migration in `app/Product/Migrations`. Messenger keeps its migration in `app/migrations`. If your local database already ran the previous Product migration history, use a fresh database for the new history.

Functional tests use the separate PostgreSQL database `app_test`. Create it, apply migrations, and run tests:

```sh
docker compose exec -T database createdb -U app app_test
docker compose exec -T php-fpm php bin/console doctrine:migrations:migrate --env=test --no-interaction
docker compose exec -T php-fpm php vendor/bin/phpspec run --all --no-interaction
```

The database user and name in the first command should match the values in your Compose environment if they differ from the defaults. The test database is separate from the development database.

`make check` creates a temporary PostgreSQL database, applies migrations, validates the Doctrine schema and Symfony container, runs PHPSpec, then rolls back the migrations. It drops the temporary database when the run ends. CI also builds the production images.

`make coverage` runs the same checks with Xdebug and reports line coverage for loaded Product code. The report excludes specs, step definitions, and in-memory fakes. Fully unloaded files are outside the denominator.

Product specifications live in the `specs` directories of `Application`, `Domain`, and `Infrastructure`. Gherkin features are in `app/Product/features`, with their step definitions in `app/Product/tests`. PHPSpec runs both specifications and features; the infrastructure specs and HTTP scenarios use PostgreSQL. To run them separately:

```sh
docker compose exec -T php-fpm php vendor/bin/phpspec run Product/Application/specs Product/Domain/specs Product/Infrastructure/specs --no-interaction
docker compose exec -T php-fpm php vendor/bin/phpspec run Product/features --no-interaction
```

PostgreSQL data persists in a named Docker volume when containers are stopped or recreated. Doctrine migrations can be applied from the running development PHP container:

```sh
docker compose exec php-fpm php bin/console doctrine:migrations:migrate --no-interaction
```

`make setup` applies development migrations, and `make prod-up` applies production migrations before starting Nginx. Direct `docker compose up` and `make up` do not apply them. To run production migrations manually, use the production Compose configuration and the same project name and environment as the running services:

```sh
COMPOSE_PROJECT_NAME=ecomchik-prod docker compose -f compose.yaml -f compose.prod.yaml \
  exec php-fpm php bin/console doctrine:migrations:migrate --no-interaction
```
