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

final class MakeModelCommand extends Command
{
    public function __construct(private Container $container)
    {
        parent::__construct('make:model');
    }

    #[\Override]
    protected function configure(): void
    {
        $this
            ->setDescription('Create a new model')
            ->addArgument('name', InputArgument::REQUIRED, 'Model class name')
            ->addOption('force', 'f', InputOption::VALUE_NONE, 'Overwrite if exists');
    }

    #[\Override]
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $name = (string) $input->getArgument('name');

        $class = Str::studly($name);
        $path = BASE_PATH . '/src/App/Models/' . $class . '.php';
        $force = (bool) $input->getOption('force');

        if (is_file($path) && ! $force) {
            $io->error('Model already exists. Use --force to overwrite.');
            return Command::FAILURE;
        }

        $table = strtolower($class) . 's';
        $template = <<<PHP
<?php

declare(strict_types=1);

namespace App\\Models;

use Walu\\Core\\Model;

final class {$class} extends Model
{
    protected string \$table = '{$table}';
    protected array \$fillable = [];
}
PHP;

        file_put_contents($path, $template);
        $io->success("Model created: {$path}");
        return Command::SUCCESS;
    }
}
