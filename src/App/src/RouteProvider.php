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

namespace App;

use Mezzio\Exception\InvalidMiddlewareException;
use Mezzio\MiddlewareFactoryInterface;
use Mezzio\Router\RouteCollectorInterface;
use Mezzio\Router\RouteProviderInterface;
use Override;

final class RouteProvider implements RouteProviderInterface
{
    /** @throws InvalidMiddlewareException */
    #[Override]
    public function registerRoutes(
        RouteCollectorInterface $routeCollector,
        MiddlewareFactoryInterface $middlewareFactory,
    ): void {
        $routeCollector->get(
            '/',
            $middlewareFactory->prepare(
                Http\RequestHandler\HomePageHandler::class,
            ),
            'home',
        );

        $routeCollector->get(
            '/ping',
            $middlewareFactory->prepare(
                Http\RequestHandler\PingHandler::class,
            ),
            'api.ping',
        );
    }
}
