<?php

declare(strict_types=1);

namespace Postgres\Query;

use Webware\MessageBus\Query\QueryInterface;

final readonly class FetchPostgresDemoQuery implements QueryInterface
{
    public function __construct(
        public string $table = 'test',
    ) {}
}
