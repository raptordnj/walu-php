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

final class MigrateRollbackCommand extends Command
{
    public function __construct(private Container $container)
    {
        parent::__construct('migrate:rollback');
    }

    #[\Override]
    protected function configure(): void
    {
        $this
            ->setDescription('Rollback the last database migration batch')
            ->addOption('step', null, InputOption::VALUE_OPTIONAL, 'Number of batches to rollback', 1)
            ->addOption('path', null, InputOption::VALUE_OPTIONAL, 'Migrations path');
    }

    #[\Override]
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $path = $input->getOption('path');
        $step = (int) $input->getOption('step');
        $step = $step < 1 ? 1 : $step;

        $migrator = $this->container->make(Migrator::class);
        $rolled = $migrator->rollback($step, is_string($path) ? $path : null);

        if ($rolled === []) {
            $io->success('Nothing to rollback.');
            return Command::SUCCESS;
        }

        foreach ($rolled as $migration) {
            $io->text("Rolled back: {$migration}");
        }

        $io->success('Rollback complete.');
        return Command::SUCCESS;
    }
}
