<?php

declare(strict_types=1);

namespace App\Http\Runtime\Container;

use App\Http\Runtime\AsyncApplicationBootstrap;
use Psr\Container\ContainerInterface;

use function dirname;

final readonly class AsyncApplicationBootstrapFactory
{
    public function __invoke(ContainerInterface $_container): AsyncApplicationBootstrap
    {
        return new AsyncApplicationBootstrap(
            dirname(
                path  : __DIR__,
                levels: 6,
            ),
        );
    }
}
