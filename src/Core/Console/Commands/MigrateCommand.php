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

final class MigrateCommand extends Command
{
    public function __construct(private Container $container)
    {
        parent::__construct('migrate');
    }

    #[\Override]
    protected function configure(): void
    {
        $this
            ->setDescription('Run the database migrations')
            ->addOption('path', null, InputOption::VALUE_OPTIONAL, 'Migrations path');
    }

    #[\Override]
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $path = $input->getOption('path');

        $migrator = $this->container->make(Migrator::class);
        $ran = $migrator->migrate(is_string($path) ? $path : null);

        if ($ran === []) {
            $io->success('Nothing to migrate.');
            return Command::SUCCESS;
        }

        foreach ($ran as $migration) {
            $io->text("Migrated: {$migration}");
        }

        $io->success('Migration complete.');
        return Command::SUCCESS;
    }
}
