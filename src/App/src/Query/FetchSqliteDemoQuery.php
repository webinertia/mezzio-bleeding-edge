<?php

declare(strict_types=1);

namespace App\Query;

use Webware\MessageBus\Query\QueryInterface;

final readonly class FetchSqliteDemoQuery implements QueryInterface
{
    public function __construct(
        public string $table = 'test',
    ) {}
}
