<?php

declare(strict_types=1);

namespace Mysql\Http\Middleware\Container;

use Mysql\Http\Middleware\MysqlDemoMiddleware;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use Webware\MessageBus\MessageBusInterface;

final class MysqlDemoMiddlewareFactory
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(ContainerInterface $container): MysqlDemoMiddleware
    {
        return new MysqlDemoMiddleware(
            bus: $container->get(MessageBusInterface::class),
        );
    }
}
