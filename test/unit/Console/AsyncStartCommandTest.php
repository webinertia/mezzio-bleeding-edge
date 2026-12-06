<?php

declare(strict_types=1);

namespace AppTest\Console;

use App\Console\AsyncStartCommand;
use App\Http\Runtime\AsyncServerStarterInterface;
use Closure;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;

use function dirname;

#[CoversClass(AsyncStartCommand::class)]
final class AsyncStartCommandTest extends TestCase
{
    #[Test]
    public function startsTheServerWithTheConfiguredRoot(): void
    {
        $config  = ['http-server' => ['port' => 8080]];
        $starter = $this->createMock(AsyncServerStarterInterface::class);

        $starter
            ->expects(static::once())
            ->method('start')
            ->with(
                $config,
                static::isInstanceOf(Closure::class),
            );

        $status = new CommandTester(new AsyncStartCommand($config, $starter))->execute([]);

        static::assertSame(Command::SUCCESS, $status);

        $root = new ReflectionMethod(AsyncStartCommand::class, 'root');

        static::assertSame(
            dirname(
                path  : __DIR__,
                levels: 3,
            ),
            $root->invoke(null),
        );
    }
}
