<?php

declare(strict_types=1);

namespace AppTest\Http\Runtime;

use App\Http\Runtime\AsyncApplicationBootstrap;
use Mezzio\Application;
use Mezzio\MiddlewareFactory;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;

use function bin2hex;
use function file_put_contents;
use function mkdir;
use function random_bytes;
use function rmdir;
use function sprintf;
use function sys_get_temp_dir;
use function unlink;

#[CoversClass(AsyncApplicationBootstrap::class)]
final class AsyncApplicationBootstrapTest extends TestCase
{
    #[Test]
    public function buildsTheApplicationAndAppliesThePipeline(): void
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

        file_put_contents(
            filename: "{$root}/config/container.php",
            data    : sprintf('<?php return \\%s::$container;', $fixture),
        );
        file_put_contents(
            filename: "{$root}/config/pipeline.php",
            data    : sprintf(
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
            AsyncApplicationBootstrapTestFixture::$container = null;
            AsyncApplicationBootstrapTestFixture::$app       = null;
            AsyncApplicationBootstrapTestFixture::$factory   = null;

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
    }
}
