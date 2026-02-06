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

final class MakeControllerCommand extends Command
{
    public function __construct(private Container $container)
    {
        parent::__construct('make:controller');
    }

    #[\Override]
    protected function configure(): void
    {
        $this
            ->setDescription('Create a new controller')
            ->addArgument('name', InputArgument::REQUIRED, 'Controller class name')
            ->addOption('force', 'f', InputOption::VALUE_NONE, 'Overwrite if exists');
    }

    #[\Override]
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $name = (string) $input->getArgument('name');

        $class = Str::studly($name);
        if (! str_ends_with($class, 'Controller')) {
            $class .= 'Controller';
        }

        $path = BASE_PATH . '/src/App/Controllers/' . $class . '.php';
        $force = (bool) $input->getOption('force');

        if (is_file($path) && ! $force) {
            $io->error('Controller already exists. Use --force to overwrite.');
            return Command::FAILURE;
        }

        $template = <<<PHP
<?php

declare(strict_types=1);

namespace App\\Controllers;

use Walu\\Core\\Controller;
use Walu\\Core\\Response;

final class {$class} extends Controller
{
    public function index(): Response
    {
        return \$this->render('home/index', [
            'title' => '{$class}',
        ]);
    }
}
PHP;

        file_put_contents($path, $template);
        $io->success("Controller created: {$path}");
        return Command::SUCCESS;
    }
}
