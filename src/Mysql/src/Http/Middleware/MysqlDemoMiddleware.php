<?php

declare(strict_types=1);

namespace Mysql\Http\Middleware;

use Mysql\Query\FetchMysqlDemoQuery;
use Override;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Webware\MessageBus\MessageBusInterface;

use function str_starts_with;

final readonly class MysqlDemoMiddleware implements MiddlewareInterface
{
    public function __construct(
        private MessageBusInterface $bus,
    ) {}

    #[Override]
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        if (! str_starts_with($request->getUri()->getPath(), '/mysql')) {
            return $handler->handle($request);
        }

        $result = $this->bus->handle(new FetchMysqlDemoQuery());

        return $handler->handle(
            $request->withAttribute('mysql.demo', $result->getResult()),
        );
    }
}
