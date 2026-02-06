<?php

declare(strict_types=1);

namespace Walu\Bridge\Laravel\Auth\Access;

final class Response
{
    private function __construct(public bool $allowed, public ?string $message = null)
    {
    }

    public static function allow(?string $message = null): self
    {
        return new self(true, $message);
    }

    public static function deny(?string $message = null): self
    {
        return new self(false, $message);
    }

    public function allowed(): bool
    {
        return $this->allowed;
    }

    public function denied(): bool
    {
        return ! $this->allowed;
    }
}
