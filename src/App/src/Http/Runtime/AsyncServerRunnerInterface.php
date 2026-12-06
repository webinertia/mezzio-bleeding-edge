<?php

declare(strict_types=1);

namespace App\Http\Runtime;

use Closure;
use Psr\Http\Server\RequestHandlerInterface;

/**
 * @internal
 */
interface AsyncServerRunnerInterface
{
    /**
     * @param array<array-key, mixed> $config
     * @param Closure(): RequestHandlerInterface $handler
     */
    public function run(array $config, Closure $handler): void;
}
