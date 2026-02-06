<?php

declare(strict_types=1);

namespace Walu\Core\Console\Commands;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Walu\Core\Container;
use Walu\Support\Str;

final class MakeCommandCommand extends Command
{
    public function __construct(private Container $container)
    {
        parent::__construct('make:command');
    }

    #[\Override]
    protected function configure(): void
    {
        $this
            ->setDescription('Create a new console command')
            ->addArgument('name', InputArgument::REQUIRED, 'Command class name')
            ->addOption('force', 'f', InputOption::VALUE_NONE, 'Overwrite if exists');
    }

    #[\Override]
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $name = (string) $input->getArgument('name');

        $class = Str::studly($name);
        if (! str_ends_with($class, 'Command')) {
            $class .= 'Command';
        }

        $base = preg_replace('/Command$/', '', $class) ?: $class;
        $commandName = 'app:' . strtolower(preg_replace('/([a-z])([A-Z])/', '$1-$2', $base));

        $path = BASE_PATH . '/src/App/Console/' . $class . '.php';
        $force = (bool) $input->getOption('force');

        if (is_file($path) && ! $force) {
            $io->error('Command already exists. Use --force to overwrite.');
            return Command::FAILURE;
        }

        $template = <<<PHP
<?php

declare(strict_types=1);

namespace App\\Console;

use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Component\\Console\\Style\\SymfonyStyle;

final class {$class} extends Command
{
    public function __construct()
    {
        parent::__construct('{$commandName}');
    }

    protected function configure(): void
    {
        \$this->setDescription('Describe your command');
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$io = new SymfonyStyle(\$input, \$output);
        \$io->success('Command executed.');
        return Command::SUCCESS;
    }
}
PHP;

        file_put_contents($path, $template);
        $io->success("Command created: {$path}");
        $io->note('Register it in config/console.php');
        return Command::SUCCESS;
    }
}
