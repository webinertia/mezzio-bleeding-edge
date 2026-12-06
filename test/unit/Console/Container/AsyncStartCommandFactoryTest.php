<?php

declare(strict_types=1);

namespace AppTest\Console\Container;

use App\Console\AsyncStartCommand;
use App\Console\Container\AsyncStartCommandFactory;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use ReflectionProperty;

#[CoversClass(AsyncStartCommandFactory::class)]
#[CoversClass(AsyncStartCommand::class)]
final class AsyncStartCommandFactoryTest extends TestCase
{
    #[Test]
    public function buildsTheCommandFromAsyncConfiguration(): void
    {
        $container = $this->createMock(ContainerInterface::class);
        $container
            ->expects(static::once())
            ->method('get')
            ->with('config')
            ->willReturn([
                'webware-async' => [
                    'http-server' => [
                        'port' => 8080,
                    ],
                ],
            ]);

        $command = new AsyncStartCommandFactory()($container);

        static::assertInstanceOf(AsyncStartCommand::class, $command);
        static::assertSame('async:start', $command->getName());

        $asyncConfig = new ReflectionProperty(AsyncStartCommand::class, 'asyncConfig');

        static::assertSame(
            ['http-server' => ['port' => 8080]],
            $asyncConfig->getValue($command),
        );
    }
}
