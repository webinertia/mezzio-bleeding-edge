<?php

declare(strict_types=1);

namespace Mysql\Query;

use Webware\MessageBus\Query\QueryInterface;

final readonly class FetchMysqlDemoQuery implements QueryInterface
{
    public function __construct(
        public string $table = 'test',
    ) {}
}
