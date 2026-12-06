<?php

declare(strict_types=1);

namespace App\Console;

use App\Http\Runtime\AsyncApplicationBootstrap;
use Override;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Exception\LogicException;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Webware\Async\Runtime\AsyncServerInitializer;

use function dirname;
use function getcwd;

#[AsCommand(
    name       : 'async:start',
    description: 'Start the TrueAsync HTTP server',
)]
final class AsyncStartCommand extends Command
{
    /**
     * @param array<array-key, mixed> $asyncConfig
     * @throws LogicException
     */
    public function __construct(
        private readonly array $asyncConfig,
    ) {
        parent::__construct();
    }

    #[Override]
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $cwd  = getcwd();
        $root = false === $cwd
            ? dirname(
                path  : __DIR__,
                levels: 4,
            ) : $cwd;

        new AsyncServerInitializer(
            config : $this->asyncConfig,
            handler: new AsyncApplicationBootstrap($root)->handler(),
        )->start();

        return Command::SUCCESS;
    }
}
