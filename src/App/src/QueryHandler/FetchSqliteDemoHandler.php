<?php

declare(strict_types=1);

namespace App\QueryHandler;

use App\Query\FetchSqliteDemoQuery;
use App\Repository\SqliteRepository;
use PhpDb\TableGateway\Exception\InvalidArgumentException;
use PhpDb\TableGateway\Exception\RuntimeException;
use Webware\MessageBus\MessageStatus;
use Webware\MessageBus\Query\QueryResult;
use Webware\MessageBus\QueryHandlerInterface;

final readonly class FetchSqliteDemoHandler implements QueryHandlerInterface
{
    public function __construct(
        private SqliteRepository $repository,
    ) {}

    /**
     * @throws InvalidArgumentException
     * @throws RuntimeException
     */
    public function handle(FetchSqliteDemoQuery $query): QueryResult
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
