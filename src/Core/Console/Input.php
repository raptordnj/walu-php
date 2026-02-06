<?php

declare(strict_types=1);

namespace Walu\Core\Console;

final class Input
{
    private string $command;
    private array $arguments = [];
    private array $options = [];

    public function __construct(array $argv)
    {
        $tokens = $argv;
        array_shift($tokens);

        $this->command = $tokens[0] ?? 'list';
        if (! empty($tokens)) {
            array_shift($tokens);
        }

        $this->parseTokens($tokens);
    }

    public function command(): string
    {
        return $this->command;
    }

    public function arguments(): array
    {
        return $this->arguments;
    }

    public function argument(int $index, mixed $default = null): mixed
    {
        return $this->arguments[$index] ?? $default;
    }

    public function options(): array
    {
        return $this->options;
    }

    public function option(string $name, mixed $default = null): mixed
    {
        if (array_key_exists($name, $this->options)) {
            return $this->options[$name];
        }

        return $default;
    }

    public function hasOption(string $name): bool
    {
        return array_key_exists($name, $this->options);
    }

    private function parseTokens(array $tokens): void
    {
        $count = count($tokens);
        for ($i = 0; $i < $count; $i++) {
            $token = $tokens[$i];

            if (str_starts_with($token, '--')) {
                $pair = substr($token, 2);
                if ($pair === '') {
                    continue;
                }

                if (str_contains($pair, '=')) {
                    [$key, $value] = explode('=', $pair, 2);
                    $this->options[$key] = $value;
                    continue;
                }

                $next = $tokens[$i + 1] ?? null;
                if ($next !== null && ! str_starts_with($next, '-')) {
                    $this->options[$pair] = $next;
                    $i++;
                } else {
                    $this->options[$pair] = true;
                }

                continue;
            }

            if (str_starts_with($token, '-') && strlen($token) > 1) {
                $flags = str_split(substr($token, 1));
                foreach ($flags as $flag) {
                    $this->options[$flag] = true;
                }
                continue;
            }

            $this->arguments[] = $token;
        }
    }
}
