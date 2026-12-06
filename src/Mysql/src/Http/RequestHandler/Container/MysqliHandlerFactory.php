<?php

declare(strict_types=1);

namespace Mysql\Http\RequestHandler\Container;

use Mezzio\Template\TemplateRendererInterface;
use Mysql\Http\RequestHandler\MysqliHandler;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;

final class MysqliHandlerFactory
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(ContainerInterface $container): MysqliHandler
    {
        $template = $container->has(TemplateRendererInterface::class)
            ? $container->get(TemplateRendererInterface::class)
            : null;

        return new MysqliHandler(
            template: $template instanceof TemplateRendererInterface ? $template : null,
        );
    }
}
