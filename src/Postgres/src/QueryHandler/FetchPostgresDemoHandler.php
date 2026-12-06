<?php

declare(strict_types=1);

namespace Postgres\QueryHandler;

use PhpDb\Sql\Exception\InvalidArgumentException as SqlInvalidArgumentException;
use PhpDb\TableGateway\Exception\InvalidArgumentException as TableGatewayInvalidArgumentException;
use PhpDb\TableGateway\Exception\RuntimeException;
use Postgres\Query\FetchPostgresDemoQuery;
use Postgres\Repository\PdoRepository;
use Webware\MessageBus\MessageStatus;
use Webware\MessageBus\Query\QueryResult;
use Webware\MessageBus\QueryHandlerInterface;

final readonly class FetchPostgresDemoHandler implements QueryHandlerInterface
{
    public function __construct(
        private PdoRepository $repository,
    ) {}

    /**
     * @throws SqlInvalidArgumentException
     * @throws TableGatewayInvalidArgumentException
     * @throws RuntimeException
     */
    public function handle(FetchPostgresDemoQuery $query): QueryResult
    {
        return new QueryResult(
            $query,
            MessageStatus::Success,
            [
                'tables' => $this->repository->tableNames(),
                'rows'   => $this->repository->rows($query->table),
            ],
        );
    }
}
