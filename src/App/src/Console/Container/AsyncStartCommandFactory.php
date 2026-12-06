<?php

declare(strict_types=1);

namespace App\Console\Container;

use App\Console\AsyncStartCommand;
use App\Http\Runtime\TrueAsyncServerStarter;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;

use function is_array;

final readonly class AsyncStartCommandFactory
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     * @throws \Symfony\Component\Console\Exception\LogicException
     */
    public function __invoke(ContainerInterface $container): AsyncStartCommand
    {
        /** @var mixed $config */
        $config = $container->get('config');

        /** @var mixed $asyncConfig */
        $asyncConfig = is_array($config) ? $config['webware-async'] ?? [] : [];

        return new AsyncStartCommand(
            is_array($asyncConfig) ? $asyncConfig : [],
            new TrueAsyncServerStarter(),
        );
    }
}
