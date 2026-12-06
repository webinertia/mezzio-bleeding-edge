<?php

declare(strict_types=1);

namespace Mysql\Http\RequestHandler\Container;

use Mezzio\Template\TemplateRendererInterface;
use Mysql\Http\RequestHandler\PdoHandler;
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
        $template = $container->has(TemplateRendererInterface::class)
            ? $container->get(TemplateRendererInterface::class)
            : null;

        return new PdoHandler(
            template: $template instanceof TemplateRendererInterface ? $template : null,
        );
    }
}
