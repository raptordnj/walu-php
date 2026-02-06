<?php

declare(strict_types=1);

namespace Walu\Bridge\Laravel\Console;

use Symfony\Component\Console\Command\Command as SymfonyCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

abstract class Command extends SymfonyCommand
{
    protected string $signature = '';
    protected string $name = '';
    protected string $description = '';

    protected InputInterface $input;
    protected OutputInterface $output;

    public function __construct()
    {
        $name = $this->name !== '' ? $this->name : $this->parseSignatureName();
        parent::__construct($name !== '' ? $name : null);

        if ($this->description !== '') {
            $this->setDescription($this->description);
        }

        $this->configureFromSignature();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->input = $input;
        $this->output = $output;

        $result = $this->handle();
        return is_int($result) ? $result : 0;
    }

    abstract public function handle(): int;

    protected function argument(?string $key = null): mixed
    {
        if ($key === null) {
            return $this->input->getArguments();
        }

        return $this->input->getArgument($key);
    }

    protected function option(?string $key = null): mixed
    {
        if ($key === null) {
            return $this->input->getOptions();
        }

        return $this->input->getOption($key);
    }

    protected function line(string $message): void
    {
        $this->output->writeln($message);
    }

    protected function info(string $message): void
    {
        $this->output->writeln('<info>' . $message . '</info>');
    }

    protected function error(string $message): void
    {
        $this->output->writeln('<error>' . $message . '</error>');
    }

    private function parseSignatureName(): string
    {
        $signature = trim($this->signature);
        if ($signature === '') {
            return '';
        }

        $parts = preg_split('/\s+/', $signature);
        return $parts[0] ?? '';
    }

    private function configureFromSignature(): void
    {
        $signature = trim($this->signature);
        if ($signature === '') {
            return;
        }

        $tokens = preg_split('/\s+/', $signature);
        if (! $tokens) {
            return;
        }

        array_shift($tokens);

        foreach ($tokens as $token) {
            if (! preg_match('/^\{(.+)\}$/', $token, $match)) {
                continue;
            }

            $definition = $match[1];

            if (str_starts_with($definition, '--')) {
                $definition = substr($definition, 2);
                $valueOptional = str_contains($definition, '=');
                $definition = rtrim($definition, '=?');

                $this->addOption(
                    $definition,
                    null,
                    $valueOptional ? InputOption::VALUE_OPTIONAL : InputOption::VALUE_NONE
                );

                continue;
            }

            $isOptional = str_ends_with($definition, '?');
            $isArray = str_ends_with($definition, '*');
            $definition = rtrim($definition, '?*');

            $mode = InputArgument::REQUIRED;
            if ($isOptional) {
                $mode = InputArgument::OPTIONAL;
            }
            if ($isArray) {
                $mode = InputArgument::IS_ARRAY | InputArgument::OPTIONAL;
            }

            $this->addArgument($definition, $mode);
        }
    }
}
