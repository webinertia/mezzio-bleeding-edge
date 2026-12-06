<?php

declare(strict_types=1);

namespace AppTest\Console;

use App\Console\AsyncStartCommand;
use App\Http\Runtime\AsyncServerRunnerInterface;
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
        $config = ['http-server' => ['port' => 8080]];
        $runner = $this->createMock(AsyncServerRunnerInterface::class);

        $runner
            ->expects(static::once())
            ->method('run')
            ->with(
                $config,
                static::isInstanceOf(Closure::class),
            );

        $status = new CommandTester(new AsyncStartCommand($config, $runner))->execute([]);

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
