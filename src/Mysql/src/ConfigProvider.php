<?php

declare(strict_types=1);

/**
 * This file is part of the Webware Mezzio Bleeding Edge package.
 *
 * Copyright (c) 2026 Joey Smith <jsmith@webinertia.net>
 * and contributors.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Mysql;

use Webware\MessageBus\ConfigProvider as MessageBusConfigProvider;
use Webware\MessageBus\MessageBusInterface;

final class ConfigProvider
{
    /** @return array<string, mixed> */
    public function getDependencies(): array
    {
        return [
            'factories'  => [
                Http\Middleware\MysqlDemoMiddleware::class =>
                    Http\Middleware\Container\MysqlDemoMiddlewareFactory::class,
                Http\RequestHandler\MysqliHandler::class  => Http\RequestHandler\Container\MysqliHandlerFactory::class,
                Http\RequestHandler\PdoHandler::class     => Http\RequestHandler\Container\PdoHandlerFactory::class,
                QueryHandler\FetchMysqlDemoHandler::class => QueryHandler\Container\FetchMysqlDemoHandlerFactory::class,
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
                'mysql::mysqli-page' => __DIR__ . '/../templates/mysql/mysqli-page.phtml',
                'mysql::pdo-page'    => __DIR__ . '/../templates/mysql/pdo-page.phtml',
            ],
            'paths' => [
                'mysql' => [__DIR__ . '/../templates/mysql'],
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
                    Query\FetchMysqlDemoQuery::class => QueryHandler\FetchMysqlDemoHandler::class,
                ],
            ],
        ];
    }
}
