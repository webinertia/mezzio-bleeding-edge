<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Query\FetchSqliteDemoQuery;
use Override;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Webware\MessageBus\MessageBusInterface;

final readonly class SqliteDemoMiddleware implements MiddlewareInterface
{
    public function __construct(
        private MessageBusInterface $bus,
    ) {}

    #[Override]
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        if ('/' !== $request->getUri()->getPath()) {
            return $handler->handle($request);
        }

        $result = $this->bus->handle(new FetchSqliteDemoQuery());

        return $handler->handle(
            $request->withAttribute('sqlite.demo', $result->getResult()),
        );
    }
}
