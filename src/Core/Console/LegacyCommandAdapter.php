<?php

declare(strict_types=1);

namespace Walu\Core\Console;

use Symfony\Component\Console\Command\Command as SymfonyCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Walu\Core\Container;

final class LegacyCommandAdapter extends SymfonyCommand
{
    public function __construct(private Command $legacy, Container $container)
    {
        parent::__construct($legacy->name());

        $this->setDescription($legacy->description());

        if ($legacy->help() !== '') {
            $this->setHelp($legacy->help());
        }

        $app = new Application($container);
        $app->addCommand($legacy);
    }

    #[\Override]
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $legacyInput = new Input($_SERVER['argv'] ?? []);
        $legacyOutput = new Output();

        return $this->legacy->handle($legacyInput, $legacyOutput);
    }
}
