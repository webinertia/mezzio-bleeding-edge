<?php

declare(strict_types=1);

namespace App\Http\Runtime;

use Closure;
use Override;
use Psr\Http\Server\RequestHandlerInterface;
use Webware\Async\Runtime\AsyncHandlerFactoryInterface;

use function App\Http\Runtime\createAsyncApplicationHandler as createHandler;

final readonly class AsyncApplicationBootstrap implements AsyncHandlerFactoryInterface
{
    public function __construct(
        private string $root,
    ) {}

    /**
     * @return Closure(): RequestHandlerInterface
     */
    #[Override]
    public function handler(): Closure
    {
        return createHandler($this->root);
    }
}
