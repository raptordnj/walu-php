<?php

declare(strict_types=1);

namespace Walu\Core\Validation;

use Illuminate\Contracts\Validation\Factory as FactoryContract;

final class ValidationFactory implements FactoryContract
{
    /** @var array<string, callable> */
    private array $extensions = [];

    /** @var array<string, callable> */
    private array $implicitExtensions = [];

    /** @var array<string, callable> */
    private array $replacers = [];

    public function make(array $data, array $rules, array $messages = [], array $attributes = []): Validator
    {
        return new Validator($data, $rules, $messages, $attributes, $this->extensions, $this->implicitExtensions, $this->replacers);
    }

    public function extend($rule, $extension, $message = null): void
    {
        $this->extensions[(string) $rule] = $extension;
        if (is_string($message)) {
            $this->replacers[(string) $rule] = fn ($msg) => $message;
        }
    }

    public function extendImplicit($rule, $extension, $message = null): void
    {
        $this->implicitExtensions[(string) $rule] = $extension;
        if (is_string($message)) {
            $this->replacers[(string) $rule] = fn ($msg) => $message;
        }
    }

    public function replacer($rule, $replacer): void
    {
        $this->replacers[(string) $rule] = $replacer;
    }
}
