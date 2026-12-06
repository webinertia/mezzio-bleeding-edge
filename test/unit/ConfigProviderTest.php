<?php

declare(strict_types=1);

namespace AppTest;

use App\ConfigProvider;
use App\Http\Middleware\Container\SqliteDemoMiddlewareFactory;
use App\Http\Middleware\SqliteDemoMiddleware;
use App\Http\RequestHandler\Container\HomePageHandlerFactory;
use App\Http\RequestHandler\HomePageHandler;
use App\Http\RequestHandler\PingHandler;
use App\Query\FetchSqliteDemoQuery;
use App\QueryHandler\Container\FetchSqliteDemoHandlerFactory;
use App\QueryHandler\FetchSqliteDemoHandler;
use App\RouteProvider;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Webware\MessageBus\ConfigProvider as MessageBusConfigProvider;
use Webware\MessageBus\MessageBusInterface;

use function dirname;

use const DIRECTORY_SEPARATOR;

#[CoversClass(ConfigProvider::class)]
#[CoversMethod(ConfigProvider::class, '__invoke')]
#[CoversMethod(ConfigProvider::class, 'getDependencies')]
#[CoversMethod(ConfigProvider::class, 'getRouteProviders')]
#[CoversMethod(ConfigProvider::class, 'getTemplates')]
final class ConfigProviderTest extends TestCase
{
    #[Test]
    public function providesDependenciesRoutesAndTemplates(): void
    {
        $app =
            dirname(
                path  : __DIR__,
                levels: 2,
            )
            . DIRECTORY_SEPARATOR
            . 'src'
            . DIRECTORY_SEPARATOR
            . 'App'
            . DIRECTORY_SEPARATOR
            . 'src';

        $dependencies = [
            'factories'  => [
                SqliteDemoMiddleware::class   => SqliteDemoMiddlewareFactory::class,
                HomePageHandler::class        => HomePageHandlerFactory::class,
                FetchSqliteDemoHandler::class => FetchSqliteDemoHandlerFactory::class,
            ],
            'invokables' => [
                PingHandler::class   => PingHandler::class,
                RouteProvider::class => RouteProvider::class,
            ],
        ];
        $router = [
            'route-providers' => [
                RouteProvider::class,
            ],
        ];
        $templates = [
            'map'            => [
                'layout::default' => "{$app}/../templates/layout/default.phtml",
                'app::home-page'  => "{$app}/../templates/app/home-page.phtml",
                'error::404'      => "{$app}/../templates/error/404.phtml",
                'error::error'    => "{$app}/../templates/error/error.phtml",
            ],
            'paths'          => [
                'app'   => ["{$app}/../templates/app"],
                'error' => ["{$app}/../templates/error"],
            ],
            'default_layout' => 'layout::default',
        ];

        $provider = new ConfigProvider();

        static::assertSame($dependencies, $provider->getDependencies());
        static::assertSame($router, $provider->getRouteProviders());
        static::assertSame($templates, $provider->getTemplates());
        static::assertSame(
            [
                'dependencies'             => $dependencies,
                'router'                   => $router,
                'templates'                => $templates,
                MessageBusInterface::class => [
                    MessageBusConfigProvider::QUERY_MAP_KEY => [
                        FetchSqliteDemoQuery::class => FetchSqliteDemoHandler::class,
                    ],
                ],
            ],
            $provider->__invoke(),
        );
    }
}
