<?php

declare(strict_types=1);

namespace Postgres\Http\RequestHandler\Container;

use Mezzio\Template\TemplateRendererInterface;
use Postgres\Http\RequestHandler\PdoHandler;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;

final class PdoHandlerFactory
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(ContainerInterface $container): PdoHandler
    {
        return new PdoHandler(
            template: $container->has(TemplateRendererInterface::class)
                ? $container->get(TemplateRendererInterface::class)
                : null,
        );
    }
}
