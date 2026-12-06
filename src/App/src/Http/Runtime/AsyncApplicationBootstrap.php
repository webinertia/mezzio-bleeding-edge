<?php

declare(strict_types=1);

namespace App\Http\Runtime;

use Closure;
use Mezzio\Application;
use Mezzio\MiddlewareFactory;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use Psr\Http\Server\RequestHandlerInterface;
use RuntimeException;
use Throwable;

final readonly class AsyncApplicationBootstrap
{
    public function __construct(
        private string $root,
    ) {}

    /**
     * @return Closure(): RequestHandlerInterface
     */
    public function handler(): Closure
    {
        $root = $this->root;

        /**
         * @throws RuntimeException
         */
        $handler = static function () use ($root): RequestHandlerInterface {
            try {
                /** @var ContainerInterface $container */
                $container = require "{$root}/config/container.php";

                $app = $container->get(Application::class);

                $factory = $container->get(MiddlewareFactory::class);

                /** @var callable $pipeline */
                $pipeline = require "{$root}/config/pipeline.php";

                $pipeline($app, $factory, $container);

                return $app;
            } catch (ContainerExceptionInterface|NotFoundExceptionInterface $exception) {
                throw new RuntimeException(
                    'Unable to build the asynchronous application container.',
                    0,
                    $exception,
                );
            } catch (Throwable $exception) {
                throw new RuntimeException(
                    'Unable to build the asynchronous application pipeline.',
                    0,
                    $exception,
                );
            }
        };

        $unbound = Closure::bind($handler, null, null);

        if (null === $unbound) {
            return $handler;
        }

        /** @var Closure(): RequestHandlerInterface $unbound */
        return $unbound;
    }
}
