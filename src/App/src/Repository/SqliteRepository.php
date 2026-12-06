<?php

declare(strict_types=1);

namespace App\Repository;

use PhpDb\Adapter\AdapterInterface;
use PhpDb\Adapter\SchemaAwareInterface;
use PhpDb\Sqlite\Metadata\Source;
use PhpDb\TableGateway\Exception\InvalidArgumentException;
use PhpDb\TableGateway\Exception\RuntimeException;
use PhpDb\TableGateway\TableGateway;

final class SqliteRepository
{
    public function __construct(
        private readonly AdapterInterface $adapter,
    ) {}

    /**
     * @return array<array-key, mixed>
     *
     * @throws InvalidArgumentException
     * @throws RuntimeException
     */
    public function rows(string $table): array
    {
        return new TableGateway($table, $this->adapter)->select()->toArray();
    }

    /** @return list<string> */
    public function tableNames(): array
    {
        /** @var AdapterInterface&SchemaAwareInterface $adapter */
        $adapter = $this->adapter;

        return new Source($adapter)->getTableNames();
    }
}
