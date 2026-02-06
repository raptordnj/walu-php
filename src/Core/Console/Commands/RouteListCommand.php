<?php

declare(strict_types=1);

namespace Walu\Core\Console\Commands;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Walu\Core\Container;
use Walu\Core\Router;

final class RouteListCommand extends Command
{
    public function __construct(private Container $container)
    {
        parent::__construct('route:list');
    }

    #[\Override]
    protected function configure(): void
    {
        $this->setDescription('List all routes');
    }

    #[\Override]
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $router = $this->container->make(Router::class);
        $routes = $router->routes();

        if ($routes === []) {
            $io->warning('No routes registered.');
            return Command::SUCCESS;
        }

        $rows = [];
        foreach ($routes as $route) {
            $rows[] = [
                implode('|', $route['methods']),
                $route['path'],
                $this->formatHandler($route['handler']),
            ];
        }

        $io->table(['Methods', 'Path', 'Handler'], $rows);

        return Command::SUCCESS;
    }

    private function formatHandler(mixed $handler): string
    {
        if (is_array($handler) && count($handler) === 2) {
            return $handler[0] . '@' . $handler[1];
        }

        if (is_string($handler)) {
            return $handler;
        }

        if (is_callable($handler)) {
            return 'Closure';
        }

        return 'Unknown';
    }
}
