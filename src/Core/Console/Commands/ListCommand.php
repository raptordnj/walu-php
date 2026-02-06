<?php

declare(strict_types=1);

namespace Walu\Core\Console\Commands;

use Walu\Core\Console\Command;
use Walu\Core\Console\Input;
use Walu\Core\Console\Output;

final class ListCommand extends Command
{
    protected string $name = 'list';
    protected string $description = 'List all available commands';

    public function handle(Input $input, Output $output): int
    {
        $output->writeln('Available commands:');

        $commands = $this->application()->commands();
        ksort($commands);

        foreach ($commands as $command) {
            $output->writeln('  ' . $command->name() . '  ' . $command->description());
        }

        return 0;
    }
}
