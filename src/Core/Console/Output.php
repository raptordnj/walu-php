<?php

declare(strict_types=1);

namespace Walu\Core\Console;

final class Output
{
    public function writeln(string $message = ''): void
    {
        echo $message . PHP_EOL;
    }

    public function info(string $message): void
    {
        $this->writeln($this->color($message, '34'));
    }

    public function success(string $message): void
    {
        $this->writeln($this->color($message, '32'));
    }

    public function warn(string $message): void
    {
        $this->writeln($this->color($message, '33'));
    }

    public function error(string $message): void
    {
        $this->writeln($this->color($message, '31'));
    }

    private function color(string $message, string $code): string
    {
        return "\033[{$code}m{$message}\033[0m";
    }
}
