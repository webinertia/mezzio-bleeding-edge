<?php

declare(strict_types=1);

namespace AppTest\Http\Runtime;

use App\Http\Runtime\AsyncApplicationBootstrap;
use Mezzio\Application;
use Mezzio\MiddlewareFactory;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\CoversFunction;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use RuntimeException;

use function bin2hex;
use function file_put_contents;
use function mkdir;
use function random_bytes;
use function rmdir;
use function sprintf;
use function sys_get_temp_dir;
use function unlink;

#[CoversClass(AsyncApplicationBootstrap::class)]
#[CoversFunction('App\Http\Runtime\createAsyncApplicationHandler')]
final class AsyncApplicationBootstrapTest extends TestCase
{
    #[Test]
    public function aContainerFailureIsReported(): void
    {
        $container = $this->createStub(ContainerInterface::class);
        $container
            ->method('get')
            ->willThrowException(new AsyncContainerException('missing'));

        $this->assertBootstrapFailureIsReported(
            $container,
            'Unable to build the asynchronous application container.',
        );
    }

    #[Test]
    public function aNotFoundFailureIsReported(): void
    {
        $container = $this->createStub(ContainerInterface::class);
        $container
            ->method('get')
            ->willThrowException(new AsyncNotFoundException('missing'));

        $this->assertBootstrapFailureIsReported(
            $container,
            'Unable to build the asynchronous application container.',
        );
    }

    #[Test]
    public function aPipelineFailureIsReported(): void
    {
        $container = $this->createStub(ContainerInterface::class);
        $container
            ->method('get')
            ->willReturnMap([
                [Application::class, $this->createStub(Application::class)],
                [MiddlewareFactory::class, $this->createStub(MiddlewareFactory::class)],
            ]);

        AsyncApplicationBootstrapTestFixture::$container = $container;
        AsyncApplicationBootstrapTestFixture::$app       = null;
        AsyncApplicationBootstrapTestFixture::$factory   = null;

        $root = $this->createRoot(
            sprintf('<?php return \\%s::$container;', AsyncApplicationBootstrapTestFixture::class),
            '<?php return static function (): void { throw new \\RuntimeException("pipeline boom"); };',
        );
        $handler = new AsyncApplicationBootstrap($root)->handler();

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Unable to build the asynchronous application pipeline.');
        $this->expectExceptionCode(0);

        try {
            $handler();
        } finally {
            $this->resetFixture();
            $this->removeRoot($root);
        }
    }

    #[Test]
    public function buildsTheApplicationAndAppliesThePipeline(): void
    {
        $app       = $this->createStub(Application::class);
        $factory   = $this->createStub(MiddlewareFactory::class);
        $container = $this->createStub(ContainerInterface::class);

        $container
            ->method('get')
            ->willReturnMap([
                [Application::class,       $app],
                [MiddlewareFactory::class, $factory],
            ]);

        $fixture = AsyncApplicationBootstrapTestFixture::class;

        $root = $this->createRoot(
            sprintf('<?php return \\%s::$container;', $fixture),
            sprintf(
                '<?php return static function ($app, $factory, $container): void { \\%1$s::$app = $app; \\%1$s::$factory = $factory; \\%1$s::$container = $container; };',
                $fixture,
            ),
        );

        AsyncApplicationBootstrapTestFixture::$container = $container;
        AsyncApplicationBootstrapTestFixture::$app       = null;
        AsyncApplicationBootstrapTestFixture::$factory   = null;

        try {
            $handler = new AsyncApplicationBootstrap($root)->handler();

            static::assertSame($app, $handler());
            static::assertSame($app, AsyncApplicationBootstrapTestFixture::$app);
            static::assertSame($factory, AsyncApplicationBootstrapTestFixture::$factory);
            static::assertSame($container, AsyncApplicationBootstrapTestFixture::$container);
        } finally {
            $this->resetFixture();
            $this->removeRoot($root);
        }
    }

    private function assertBootstrapFailureIsReported(
        ContainerInterface $container,
        string $expectedMessage,
    ): void {
        AsyncApplicationBootstrapTestFixture::$container = $container;
        AsyncApplicationBootstrapTestFixture::$app       = null;
        AsyncApplicationBootstrapTestFixture::$factory   = null;

        $root = $this->createRoot(
            sprintf('<?php return \\%s::$container;', AsyncApplicationBootstrapTestFixture::class),
            '<?php return static function (): void {};',
        );
        $handler = new AsyncApplicationBootstrap($root)->handler();

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage($expectedMessage);
        $this->expectExceptionCode(0);

        try {
            $handler();
        } finally {
            $this->resetFixture();
            $this->removeRoot($root);
        }
    }

    private function createRoot(string $containerCode, string $pipelineCode): string
    {
        $root =
            sys_get_temp_dir()
            . '/async-bootstrap-'
            . bin2hex(random_bytes(
                length: 4,
            ));
        mkdir(
            directory  : "{$root}/config",
            permissions: 0o777,
            recursive  : true,
        );

        file_put_contents(
            filename: "{$root}/config/container.php",
            data    : $containerCode,
        );
        file_put_contents(
            filename: "{$root}/config/pipeline.php",
            data    : $pipelineCode,
        );

        return $root;
    }

    private function removeRoot(string $root): void
    {
        unlink(
            filename: "{$root}/config/container.php",
        );
        unlink(
            filename: "{$root}/config/pipeline.php",
        );
        rmdir(
            directory: "{$root}/config",
        );
        rmdir(
            directory: $root,
        );
    }

    private function resetFixture(): void
    {
        AsyncApplicationBootstrapTestFixture::$container = null;
        AsyncApplicationBootstrapTestFixture::$app       = null;
        AsyncApplicationBootstrapTestFixture::$factory   = null;
    }
}
