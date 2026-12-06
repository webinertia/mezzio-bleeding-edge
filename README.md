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
- Currently mezzio/mezzio-tooling can not be installed due to a conflict with stratigility.
  Which means that laminas/laminas-development-mode can not be installed. However, you can enable development
  mode manually in a config file with the following values.

  ```php
    'debug'                        => true,
    ConfigAggregator::ENABLE_CACHE => false,
    ```

- It sets en-US as the html elements lang attribute value.
- It uses Mago for static analysis and linting, through the shared `webware/webware-tools` configuration.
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

Use `wslc` instead of `docker` on Windows, per the container runtime rule in
`.github/copilot-instructions.md`.

```json
    "require": {
        "php": "~8.4.1 || ~8.5.0 || ~8.6.0",
        "laminas/laminas-component-installer": "^3.7",
        "laminas/laminas-config-aggregator": "^1.19",
        "laminas/laminas-diactoros": "^3.8",
        "laminas/laminas-servicemanager": "^4.5",
        "laminas/laminas-stdlib": "^3.21",
        "laminas/laminas-view": "^3.0",
        "mezzio/mezzio": "^3.26",
        "mezzio/mezzio-fastroute": "^3.14",
        "mezzio/mezzio-helpers": "^5.20",
        "mezzio/mezzio-laminasviewrenderer": "^3.0"
    },
    "require-dev": {
        "infection/infection": "^0.35.0",
        "phpbench/phpbench": "^1.7",
        "phpunit/phpunit": "^13.4.4",
        "roave/backward-compatibility-check": "^8.21.0",
        "roave/security-advisories": "dev-master",
        "webware/traccio": "1.1.x-dev",
        "webware/webware-tools": "^1.1.8"
    },
```
