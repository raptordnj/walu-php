<?php

declare(strict_types=1);

namespace Walu\Core\Console;

use Throwable;
use Walu\Core\Container;

final class Application
{
    /** @var array<string, Command> */
    private array $commands = [];

    public function __construct(private Container $container)
    {
    }

    /**
     * @param array<int, class-string<Command>> $commandClasses
     */
    public function register(array $commandClasses): void
    {
        foreach ($commandClasses as $class) {
            $command = $this->container->make($class);
            $command->setApplication($this);
            $this->commands[$command->name()] = $command;
        }
    }

    public function commands(): array
    {
        return $this->commands;
    }

    public function addCommand(Command $command): void
    {
        $command->setApplication($this);
        $this->commands[$command->name()] = $command;
    }

    public function run(array $argv): int
    {
        $input = new Input($argv);
        $output = new Output();
        $name = $input->command();

        if (! isset($this->commands[$name])) {
            $output->error("Command '{$name}' not found.");
            $name = 'list';
        }

        try {
            return $this->commands[$name]->handle($input, $output);
        } catch (Throwable $e) {
            $output->error($e->getMessage());
            return 1;
        }
    }
}
