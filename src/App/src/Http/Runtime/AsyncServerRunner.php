<?php

declare(strict_types=1);

namespace App\Http\Runtime;

use Closure;
use Override;
use Psr\Http\Server\RequestHandlerInterface;
use Webware\Async\Runtime\AsyncServerInitializer;

final readonly class AsyncServerRunner implements AsyncServerRunnerInterface
{
    /**
     * @param array<array-key, mixed> $config
     * @param Closure(): RequestHandlerInterface $handler
     */
    #[Override]
    public function run(array $config, Closure $handler): void
    {
        new AsyncServerInitializer(
            config : $config,
            handler: $handler,
        )->start();
    }
}
