<?php

declare(strict_types=1);

namespace Walu\Core\Console\Commands;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Walu\Core\Container;
use Walu\Core\Database\Seeders\Seeder;

final class DbSeedCommand extends Command
{
    public function __construct(private Container $container)
    {
        parent::__construct('db:seed');
    }

    #[\Override]
    protected function configure(): void
    {
        $this
            ->setDescription('Seed the database with records')
            ->addOption('class', null, InputOption::VALUE_OPTIONAL, 'Seeder class to run')
            ->addOption('path', null, InputOption::VALUE_OPTIONAL, 'Seeders path');
    }

    #[\Override]
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $path = $input->getOption('path');
        $class = $input->getOption('class');

        $seedersPath = $this->resolvePath(is_string($path) ? $path : '');
        $this->requireSeeders($seedersPath);

        $className = $this->resolveClass(is_string($class) ? $class : '');
        if (! class_exists($className)) {
            $io->error("Seeder class not found: {$className}");
            return Command::FAILURE;
        }

        $seeder = $this->container->make($className);
        if ($seeder instanceof Seeder) {
            $seeder->setContainer($this->container);
        }

        if (! method_exists($seeder, 'run')) {
            $io->error("Seeder {$className} has no run() method.");
            return Command::FAILURE;
        }

        $seeder->run();

        $io->success("Database seeded: {$className}");
        return Command::SUCCESS;
    }

    private function resolvePath(string $path): string
    {
        if ($path === '') {
            return (string) config('database.seeders_path', BASE_PATH . '/database/seeders');
        }

        if (str_starts_with($path, '/')) {
            return $path;
        }

        return rtrim(BASE_PATH, '/') . '/' . ltrim($path, '/');
    }

    private function resolveClass(string $class): string
    {
        $class = $class !== '' ? $class : 'Database\\Seeders\\DatabaseSeeder';
        if (! str_contains($class, '\\')) {
            $class = 'Database\\Seeders\\' . $class;
        }

        return $class;
    }

    private function requireSeeders(string $path): void
    {
        if (! is_dir($path)) {
            return;
        }

        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($files as $file) {
            if (! $file->isFile()) {
                continue;
            }

            if (strtolower($file->getExtension()) !== 'php') {
                continue;
            }

            require_once $file->getPathname();
        }
    }
}
