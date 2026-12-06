<?php

declare(strict_types=1);

namespace AppTest\Http\Runtime\Container;

use App\Http\Runtime\AsyncApplicationBootstrap;
use App\Http\Runtime\Container\AsyncApplicationBootstrapFactory;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use ReflectionProperty;

use function dirname;

#[CoversClass(AsyncApplicationBootstrapFactory::class)]
final class AsyncApplicationBootstrapFactoryTest extends TestCase
{
    #[Test]
    public function buildsABootstrapForTheApplicationRoot(): void
    {
        $bootstrap = new AsyncApplicationBootstrapFactory()($this->createStub(ContainerInterface::class));
        $root      = new ReflectionProperty(AsyncApplicationBootstrap::class, 'root');

        static::assertSame(
            dirname(
                path  : __DIR__,
                levels: 5,
            ),
            $root->getValue($bootstrap),
        );
    }
}
