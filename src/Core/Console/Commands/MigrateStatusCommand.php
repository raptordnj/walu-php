<?php

declare(strict_types=1);

namespace Walu\Core\Console\Commands;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Walu\Core\Container;
use Walu\Core\Database\Migrations\Migrator;

final class MigrateStatusCommand extends Command
{
    public function __construct(private Container $container)
    {
        parent::__construct('migrate:status');
    }

    #[\Override]
    protected function configure(): void
    {
        $this
            ->setDescription('Show the status of each migration')
            ->addOption('path', null, InputOption::VALUE_OPTIONAL, 'Migrations path');
    }

    #[\Override]
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $path = $input->getOption('path');

        $migrator = $this->container->make(Migrator::class);
        $rows = $migrator->status(is_string($path) ? $path : null);

        if ($rows === []) {
            $io->warning('No migrations found.');
            return Command::SUCCESS;
        }

        $table = [];
        foreach ($rows as $row) {
            $table[] = [
                $row['migration'],
                $row['status'],
                $row['batch'] ?? '-',
            ];
        }

        $io->table(['Migration', 'Status', 'Batch'], $table);
        return Command::SUCCESS;
    }
}
