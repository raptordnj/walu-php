<?php

declare(strict_types=1);

namespace Walu\Core\Console\Commands;

use Walu\Core\Console\Command;
use Walu\Core\Console\Input;
use Walu\Core\Console\Output;

final class HelpCommand extends Command
{
    protected string $name = 'help';
    protected string $description = 'Show help for a command';

    public function handle(Input $input, Output $output): int
    {
        $commandName = $input->argument(0);
        if ($commandName === null) {
            $list = $this->application()->commands()['list'] ?? null;
            if ($list) {
                return $list->handle($input, $output);
            }
            $output->warn('No commands registered.');
            return 0;
        }

        $commandName = (string) $commandName;
        $commands = $this->application()->commands();

        if (! isset($commands[$commandName])) {
            $output->error("Command '{$commandName}' not found.");
            return 1;
        }

        $command = $commands[$commandName];
        $output->writeln($command->name());
        $output->writeln($command->description());

        $help = $command->help();
        if ($help !== '') {
            $output->writeln('');
            $output->writeln($help);
        }

        return 0;
    }
}
