<?php

declare(strict_types=1);

namespace Mysql\QueryHandler\Container;

use Mysql\QueryHandler\FetchMysqlDemoHandler;
use Mysql\Repository\MysqlRepository;
use PhpDb\Adapter\AdapterInterface;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;

final class FetchMysqlDemoHandlerFactory
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(ContainerInterface $container): FetchMysqlDemoHandler
    {
        return new FetchMysqlDemoHandler(
            repository: new MysqlRepository(
                adapter: $container->get(AdapterInterface::class),
            ),
        );
    }
}
