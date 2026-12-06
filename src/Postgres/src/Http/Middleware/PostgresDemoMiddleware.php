<?php

declare(strict_types=1);

namespace Postgres\Http\Middleware;

use Override;
use Postgres\Query\FetchPostgresDemoQuery;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Webware\MessageBus\MessageBusInterface;

use function str_starts_with;

final readonly class PostgresDemoMiddleware implements MiddlewareInterface
{
    public function __construct(
        private MessageBusInterface $bus,
    ) {}

    #[Override]
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        if (! str_starts_with($request->getUri()->getPath(), '/postgres')) {
            return $handler->handle($request);
        }

        $result = $this->bus->handle(new FetchPostgresDemoQuery());

        return $handler->handle(
            $request->withAttribute('postgres.demo', $result->getResult()),
        );
    }
}
