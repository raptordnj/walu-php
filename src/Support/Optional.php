<?php

declare(strict_types=1);

namespace Walu\Support;

final class Optional
{
    public function __construct(private mixed $value)
    {
    }

    public function __get(string $name): mixed
    {
        if ($this->value === null) {
            return null;
        }

        return $this->value->{$name} ?? null;
    }

    public function __call(string $name, array $arguments): mixed
    {
        if ($this->value === null) {
            return null;
        }

        if (is_object($this->value) && method_exists($this->value, $name)) {
            return $this->value->{$name}(...$arguments);
        }

        return null;
    }

    public function value(): mixed
    {
        return $this->value;
    }
}
