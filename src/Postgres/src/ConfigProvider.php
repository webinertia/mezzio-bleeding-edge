<?php

declare(strict_types=1);

namespace Postgres;

use Webware\MessageBus\ConfigProvider as MessageBusConfigProvider;
use Webware\MessageBus\MessageBusInterface;

final class ConfigProvider
{
    /** @return array<string, mixed> */
    public function getDependencies(): array
    {
        return [
            'factories'  => [
                Http\Middleware\PostgresDemoMiddleware::class =>
                    Http\Middleware\Container\PostgresDemoMiddlewareFactory::class,
                Http\RequestHandler\PdoHandler::class => Http\RequestHandler\Container\PdoHandlerFactory::class,
                QueryHandler\FetchPostgresDemoHandler::class =>
                    QueryHandler\Container\FetchPostgresDemoHandlerFactory::class,
            ],
            'invokables' => [
                RouteProvider::class => RouteProvider::class,
            ],
        ];
    }

    /** @return array<string, mixed> */
    public function getRouteProviders(): array
    {
        return [
            'route-providers' => [
                RouteProvider::class,
            ],
        ];
    }

    /** @return array<string, mixed> */
    public function getTemplates(): array
    {
        return [
            'map'   => [
                'postgres::pdo' => __DIR__ . '/../templates/postgres/pdo.phtml',
            ],
            'paths' => [
                'postgres' => [__DIR__ . '/../templates/postgres'],
            ],
        ];
    }

    /** @return array<string, mixed> */
    public function __invoke(): array
    {
        return [
            'dependencies'             => $this->getDependencies(),
            'router'                   => $this->getRouteProviders(),
            'templates'                => $this->getTemplates(),
            MessageBusInterface::class => [
                MessageBusConfigProvider::QUERY_MAP_KEY => [
                    Query\FetchPostgresDemoQuery::class => QueryHandler\FetchPostgresDemoHandler::class,
                ],
            ],
        ];
    }
}
