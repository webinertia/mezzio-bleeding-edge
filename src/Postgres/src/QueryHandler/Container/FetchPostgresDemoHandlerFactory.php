<?php

declare(strict_types=1);

namespace Postgres\QueryHandler\Container;

use PhpDb\Adapter\AdapterInterface;
use Postgres\QueryHandler\FetchPostgresDemoHandler;
use Postgres\Repository\PdoRepository;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;

final class FetchPostgresDemoHandlerFactory
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(ContainerInterface $container): FetchPostgresDemoHandler
    {
        return new FetchPostgresDemoHandler(
            repository: new PdoRepository(
                adapter: $container->get(AdapterInterface::class),
            ),
        );
    }
}
