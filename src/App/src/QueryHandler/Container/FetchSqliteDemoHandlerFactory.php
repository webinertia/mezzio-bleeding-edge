<?php

declare(strict_types=1);

namespace App\QueryHandler\Container;

use App\QueryHandler\FetchSqliteDemoHandler;
use App\Repository\SqliteRepository;
use PhpDb\Adapter\AdapterInterface;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;

final class FetchSqliteDemoHandlerFactory
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(ContainerInterface $container): FetchSqliteDemoHandler
    {
        return new FetchSqliteDemoHandler(
            repository: new SqliteRepository(
                adapter: $container->get(AdapterInterface::class),
            ),
        );
    }
}
