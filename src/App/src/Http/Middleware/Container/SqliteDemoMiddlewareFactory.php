<?php

declare(strict_types=1);

namespace App\Http\Middleware\Container;

use App\Http\Middleware\SqliteDemoMiddleware;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use Webware\MessageBus\MessageBusInterface;

final class SqliteDemoMiddlewareFactory
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(ContainerInterface $container): SqliteDemoMiddleware
    {
        return new SqliteDemoMiddleware(
            bus: $container->get(MessageBusInterface::class),
        );
    }
}
