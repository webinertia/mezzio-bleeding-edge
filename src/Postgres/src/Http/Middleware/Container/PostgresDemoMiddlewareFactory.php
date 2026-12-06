<?php

declare(strict_types=1);

namespace Postgres\Http\Middleware\Container;

use Postgres\Http\Middleware\PostgresDemoMiddleware;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use Webware\MessageBus\MessageBusInterface;

final class PostgresDemoMiddlewareFactory
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(ContainerInterface $container): PostgresDemoMiddleware
    {
        return new PostgresDemoMiddleware(
            bus: $container->get(MessageBusInterface::class),
        );
    }
}
