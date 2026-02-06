<?php

declare(strict_types=1);

namespace Walu\Core\Console\Commands;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Walu\Support\Str;

final class MakeSeederCommand extends Command
{
    public function __construct()
    {
        parent::__construct('make:seeder');
    }

    #[\Override]
    protected function configure(): void
    {
        $this
            ->setDescription('Create a new database seeder')
            ->addArgument('name', InputArgument::REQUIRED, 'Seeder class name')
            ->addOption('force', 'f', InputOption::VALUE_NONE, 'Overwrite if exists');
    }

    #[\Override]
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $name = (string) $input->getArgument('name');

        $class = Str::studly($name);
        if (! str_ends_with($class, 'Seeder')) {
            $class .= 'Seeder';
        }

        $path = BASE_PATH . '/database/seeders/' . $class . '.php';
        $force = (bool) $input->getOption('force');

        if (is_file($path) && ! $force) {
            $io->error('Seeder already exists. Use --force to overwrite.');
            return Command::FAILURE;
        }

        $template = <<<PHP
<?php

declare(strict_types=1);

namespace Database\\Seeders;

use Walu\\Core\\Database\\Seeders\\Seeder;

final class {$class} extends Seeder
{
    public function run(): void
    {
        // TODO: seed your tables
    }
}
PHP;

        file_put_contents($path, $template);
        $io->success("Seeder created: {$path}");
        return Command::SUCCESS;
    }
}
