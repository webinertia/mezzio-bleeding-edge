<?php

declare(strict_types=1);

namespace AppTest\Http\Runtime;

use Mezzio\Application;
use Mezzio\MiddlewareFactory;
use Psr\Container\ContainerInterface;

final class AsyncApplicationBootstrapTestFixture
{
    public static ?ContainerInterface $container = null;

    public static ?Application $app = null;

    public static ?MiddlewareFactory $factory = null;
}
