<?php

declare(strict_types=1);

namespace Postgres\Repository;

use PhpDb\Adapter\AdapterInterface;
use PhpDb\Adapter\SchemaAwareInterface;
use PhpDb\Pgsql\Metadata;
use PhpDb\Sql\Exception\InvalidArgumentException as SqlInvalidArgumentException;
use PhpDb\TableGateway\Exception\InvalidArgumentException as TableGatewayInvalidArgumentException;
use PhpDb\TableGateway\Exception\RuntimeException;
use PhpDb\TableGateway\TableGateway;

final class PdoRepository
{
    public function __construct(
        private readonly AdapterInterface $adapter,
    ) {}

    /**
     * @return array<array-key, mixed>
     *
     * @throws SqlInvalidArgumentException
     * @throws TableGatewayInvalidArgumentException
     * @throws RuntimeException
     */
    public function rows(string $table): array
    {
        $gateway = new TableGateway($table, $this->adapter);
        $select  = $gateway->getSql()->select();

        return $gateway->selectWith($select)->toArray();
    }

    /** @return list<string> */
    public function tableNames(): array
    {
        /** @var AdapterInterface&SchemaAwareInterface $adapter */
        $adapter = $this->adapter;

        return new Metadata\Source($adapter)->getTableNames();
    }
}
