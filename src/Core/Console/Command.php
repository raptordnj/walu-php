<?php

declare(strict_types=1);

namespace Walu\Core\Console;

use Walu\Core\Container;

abstract class Command
{
    protected string $name = '';
    protected string $description = '';
    protected string $help = '';
    protected ?Application $application = null;

    public function __construct(protected Container $container)
    {
    }

    public function name(): string
    {
        return $this->name;
    }

    public function description(): string
    {
        return $this->description;
    }

    public function help(): string
    {
        return $this->help;
    }

    public function setApplication(Application $application): void
    {
        $this->application = $application;
    }

    public function application(): Application
    {
        if ($this->application === null) {
            throw new \RuntimeException('Command application not set.');
        }

        return $this->application;
    }

    abstract public function handle(Input $input, Output $output): int;
}
