# webware/mezzio-bleeding-edge

[![PHP Version](https://img.shields.io/packagist/php-v/webware/mezzio-bleeding-edge)](https://packagist.org/packages/webware/mezzio-bleeding-edge)
[![Latest Version](https://img.shields.io/packagist/v/webware/mezzio-bleeding-edge)](https://packagist.org/packages/webware/mezzio-bleeding-edge)
[![License](https://img.shields.io/github/license/webinertia/mezzio-bleeding-edge)](LICENSE)
[![Continuous Integration](https://github.com/webinertia/mezzio-bleeding-edge/actions/workflows/required/webinertia/.github/.github/workflows/continuous-integration.yml/badge.svg)](https://github.com/webinertia/mezzio-bleeding-edge/actions/workflows/required/webinertia/.github/.github/workflows/continuous-integration.yml)
[![codecov](https://codecov.io/gh/webinertia/mezzio-bleeding-edge/graph/badge.svg)](https://codecov.io/gh/webinertia/mezzio-bleeding-edge)
[![Mutation testing badge](https://img.shields.io/endpoint?style=flat&url=https%3A%2F%2Fbadge-api.stryker-mutator.io%2Fgithub.com%2Fwebinertia%2Fmezzio-bleeding-edge%2F1.1.x)](https://dashboard.stryker-mutator.io/reports/github.com/webinertia/mezzio-bleeding-edge/1.1.x)

This is a custom Mezzio skeleton which is built from the latest releases of all dependencies (to the extent possible).

- Skeleton uses a RouteProvider for routes instead of a config/routes.php file.
- It uses laminas/laminas-stratigility:"^4.3.0"
- Development mode is provided by `webware/webware-console`. Enabling or disabling it also drops the
  aggregated configuration cache, so a stale cache cannot survive a mode change.

  ```bash
  composer dev:status
  composer dev:enable
  composer dev:disable
  composer dev:clear-cache
  ```

- It sets en-US as the html elements lang attribute value.
- It uses Mago for static analysis and linting, through the shared `webware/webware-tools` configuration.
- The configuration provider list is explicit. `laminas/laminas-component-installer` is disabled
  because `webware-configmanager` rejects duplicate providers.
- It uses Pico css framework rather than Bootstrap.
- It loads HTMX from a CDN.

Other than those details its setup pretty much the way you would expect a standard build of mezzio/mezzio-skeleton.
See below for the list of packages that are currently in use.

Why? Becuase those are the tools I usually start with for prototyping.

I'm sure this goes without saying but all you need do is fork/clone this locally and then run

```bash
composer install
```

The toolchain also runs in a container, so no native PHP install is needed:

```bash
docker compose up -d
docker compose exec tooling composer install
docker compose exec tooling composer test
docker compose exec tooling composer test-integration
docker compose exec tooling mago lint
docker compose down
```

On this Windows machine, import `compose.yml` and `compose.async.yml` through WSL Container
Desktop. The compose files remain Docker Compose v2 compatible for CI and Linux hosts.

## TrueAsync server

The async runtime uses `true_async_server` from the `trueasync/php-true-async` image. The
extension owns the listener, HTTP parsing, static files, workers, hot reload, and shutdown.
`webware/webware-async` only maps the extension request and response to PSR-7.

```bash
docker compose -f compose.yml -f compose.async.yml up --build
docker compose -f compose.yml -f compose.async.yml exec async composer test
```

`async:start` is provided by `webware/webware-async` and mapped through `webware/webware-console` and is started with:

```bash
php vendor/bin/webware async:start
```

Development mode enables hot reload through `WEBWARE_ASYNC_HOT_RELOAD=1`. The worker count comes
from `WEBWARE_ASYNC_WORKERS`, defaulting to `Async\available_parallelism()`.

```json
    "require": {
        "php": "~8.4.1 || ~8.5.0 || ~8.6.0",
        "laminas/laminas-component-installer": "^3.7",
        "laminas/laminas-diactoros": "^3.8",
        "laminas/laminas-servicemanager": "^4.5",
        "laminas/laminas-stdlib": "^3.21",
        "laminas/laminas-view": "^3.0",
        "mezzio/mezzio": "^3.26",
        "mezzio/mezzio-fastroute": "^3.14",
        "mezzio/mezzio-helpers": "^5.20",
        "mezzio/mezzio-laminasviewrenderer": "^3.0",
        "webware/webware-async": "@dev",
        "webware/webware-configmanager": "1.0.x-dev",
        "webware/webware-console": "1.0.x-dev",
        "webware/webware-tools": "^2.0"
    },
    "require-dev": {
        "infection/infection": "^0.35.0",
        "phpbench/phpbench": "^1.7",
        "phpunit/phpunit": "^13.4.4",
        "roave/security-advisories": "dev-master",
        "webware/traccio": "1.1.x-dev"
    },
```
