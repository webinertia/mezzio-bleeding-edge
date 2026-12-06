<?php

declare(strict_types=1);

namespace Mysql\QueryHandler;

use Mysql\Query\FetchMysqlDemoQuery;
use Mysql\Repository\MysqlRepository;
use PhpDb\TableGateway\Exception\InvalidArgumentException;
use PhpDb\TableGateway\Exception\RuntimeException;
use Webware\MessageBus\MessageStatus;
use Webware\MessageBus\Query\QueryResult;
use Webware\MessageBus\QueryHandlerInterface;

final readonly class FetchMysqlDemoHandler implements QueryHandlerInterface
{
    public function __construct(
        private MysqlRepository $repository,
    ) {}

    /**
     * @throws InvalidArgumentException
     * @throws RuntimeException
     */
    public function handle(FetchMysqlDemoQuery $query): QueryResult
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
