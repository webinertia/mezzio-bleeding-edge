<?php

declare(strict_types=1);

namespace App\Console;

use App\Http\Runtime\AsyncApplicationBootstrap;
use App\Http\Runtime\AsyncServerStarterInterface;
use Override;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Exception\LogicException;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

use function dirname;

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
        private readonly AsyncServerStarterInterface $starter,
    ) {
        parent::__construct();
    }

    private static function root(): string
    {
        return dirname(
            path  : __DIR__,
            levels: 4,
        );
    }

    #[Override]
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->starter->start(
            $this->asyncConfig,
            new AsyncApplicationBootstrap(self::root())->handler(),
        );

        return Command::SUCCESS;
    }
}
