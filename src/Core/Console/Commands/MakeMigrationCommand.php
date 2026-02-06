<?php

declare(strict_types=1);

namespace Walu\Core\Console\Commands;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Walu\Core\Container;
use Walu\Support\Str;

final class MakeMigrationCommand extends Command
{
    public function __construct(private Container $container)
    {
        parent::__construct('make:migration');
    }

    #[\Override]
    protected function configure(): void
    {
        $this
            ->setDescription('Create a new migration file')
            ->addArgument('name', InputArgument::REQUIRED, 'Migration name');
    }

    #[\Override]
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $name = (string) $input->getArgument('name');

        $timestamp = date('YmdHis');
        $fileName = $timestamp . '_' . $name . '.php';
        $class = Str::studly($name);

        $path = BASE_PATH . '/database/migrations/' . $fileName;

        if (is_file($path)) {
            $io->error('Migration already exists.');
            return Command::FAILURE;
        }

        $template = <<<PHP
<?php

declare(strict_types=1);

use PDO;

final class {$class}
{
    public function up(PDO \$pdo): void
    {
        // TODO: write migration
    }

    public function down(PDO \$pdo): void
    {
        // TODO: write rollback
    }
}
PHP;

        file_put_contents($path, $template);
        $io->success("Migration created: {$path}");
        return Command::SUCCESS;
    }
}
