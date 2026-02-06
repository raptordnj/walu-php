<?php

declare(strict_types=1);

namespace Walu\Core\Validation;

use Illuminate\Contracts\Validation\Validator as ValidatorContract;
use Illuminate\Contracts\Support\MessageProvider;
use Walu\Bridge\Laravel\Validation\ValidationException;

final class Validator implements ValidatorContract, MessageProvider
{
    /** @var array<string, mixed> */
    private array $data;

    /** @var array<string, array<int, string>> */
    private array $rules;

    /** @var array<string, string> */
    private array $messages;

    /** @var array<string, string> */
    private array $attributes;

    /** @var array<string, array<int, string>> */
    private array $failed = [];

    private MessageBag $errors;

    /** @var array<string, callable> */
    private array $extensions;

    /** @var array<string, callable> */
    private array $implicitExtensions;

    /** @var array<string, callable> */
    private array $replacers;

    /** @var array<int, callable> */
    private array $afterCallbacks = [];

    public function __construct(
        array $data,
        array $rules,
        array $messages = [],
        array $attributes = [],
        array $extensions = [],
        array $implicitExtensions = [],
        array $replacers = []
    ) {
        $this->data = $data;
        $this->rules = $this->normalizeRules($rules);
        $this->messages = $messages;
        $this->attributes = $attributes;
        $this->extensions = $extensions;
        $this->implicitExtensions = $implicitExtensions;
        $this->replacers = $replacers;
        $this->errors = new MessageBag();
    }

    public function validate(): array
    {
        if ($this->fails()) {
            throw new ValidationException($this);
        }

        return $this->validated();
    }

    public function validated(): array
    {
        if ($this->fails()) {
            throw new ValidationException($this);
        }

        $validated = [];
        foreach ($this->rules as $field => $rules) {
            if (array_key_exists($field, $this->data)) {
                $validated[$field] = $this->data[$field];
            }
        }

        return $validated;
    }

    public function fails(): bool
    {
        $this->errors = new MessageBag();
        $this->failed = [];

        foreach ($this->rules as $field => $rules) {
            $value = $this->data[$field] ?? null;
            $nullable = in_array('nullable', $rules, true);

            foreach ($rules as $rule) {
                if ($rule === 'nullable') {
                    continue;
                }

                $ruleName = $rule;
                $parameters = [];

                if (str_contains($rule, ':')) {
                    [$ruleName, $paramString] = explode(':', $rule, 2);
                    $parameters = $paramString !== '' ? explode(',', $paramString) : [];
                }

                $ruleName = strtolower($ruleName);

                if ($nullable && ($value === null || $value === '')) {
                    continue;
                }

                $passed = $this->passesRule($field, $value, $ruleName, $parameters);

                if (! $passed) {
                    $this->addFailure($field, $ruleName);
                }
            }
        }

        foreach ($this->afterCallbacks as $callback) {
            $callback($this);
        }

        return $this->errors()->isNotEmpty();
    }

    public function failed(): array
    {
        return $this->failed;
    }

    public function sometimes($attribute, $rules, callable $callback): self
    {
        $attributes = (array) $attribute;
        $rules = $this->normalizeRules(is_array($rules) ? $rules : [$attribute => $rules]);

        if (! $callback($this->data)) {
            return $this;
        }

        foreach ($attributes as $attr) {
            if (isset($rules[$attr])) {
                $this->rules[$attr] = array_merge($this->rules[$attr] ?? [], $rules[$attr]);
            }
        }

        return $this;
    }

    public function after($callback): self
    {
        if (is_callable($callback)) {
            $this->afterCallbacks[] = $callback;
        }
        return $this;
    }

    public function errors(): MessageBag
    {
        return $this->errors;
    }

    public function getMessageBag(): MessageBag
    {
        return $this->errors();
    }

    private function passesRule(string $field, mixed $value, string $rule, array $parameters): bool
    {
        if (isset($this->extensions[$rule])) {
            return (bool) ($this->extensions[$rule])($field, $value, $parameters, $this);
        }

        if (isset($this->implicitExtensions[$rule])) {
            return (bool) ($this->implicitExtensions[$rule])($field, $value, $parameters, $this);
        }

        return match ($rule) {
            'required' => ! ($value === null || $value === '' || $value === []),
            'string' => $value === null || is_string($value),
            'integer' => $value === null || filter_var($value, FILTER_VALIDATE_INT) !== false,
            'numeric' => $value === null || is_numeric($value),
            'boolean' => $value === null || is_bool($value) || in_array($value, [0, 1, '0', '1', 'true', 'false'], true),
            'array' => $value === null || is_array($value),
            'email' => $value === null || filter_var($value, FILTER_VALIDATE_EMAIL) !== false,
            'min' => $this->minRule($value, $parameters),
            'max' => $this->maxRule($value, $parameters),
            'in' => $value === null || in_array((string) $value, $parameters, true),
            'regex' => $this->regexRule($value, $parameters),
            default => true,
        };
    }

    private function minRule(mixed $value, array $parameters): bool
    {
        $min = (int) ($parameters[0] ?? 0);
        if ($value === null) {
            return true;
        }
        if (is_numeric($value)) {
            return (float) $value >= $min;
        }
        if (is_string($value)) {
            return mb_strlen($value, 'UTF-8') >= $min;
        }
        if (is_array($value)) {
            return count($value) >= $min;
        }
        return true;
    }

    private function maxRule(mixed $value, array $parameters): bool
    {
        $max = (int) ($parameters[0] ?? PHP_INT_MAX);
        if ($value === null) {
            return true;
        }
        if (is_numeric($value)) {
            return (float) $value <= $max;
        }
        if (is_string($value)) {
            return mb_strlen($value, 'UTF-8') <= $max;
        }
        if (is_array($value)) {
            return count($value) <= $max;
        }
        return true;
    }

    private function regexRule(mixed $value, array $parameters): bool
    {
        if ($value === null) {
            return true;
        }
        $pattern = $parameters[0] ?? '';
        if ($pattern === '') {
            return true;
        }
        return preg_match($pattern, (string) $value) === 1;
    }

    private function addFailure(string $field, string $rule): void
    {
        $this->failed[$field][] = $rule;

        $messageKey = $field . '.' . $rule;
        $message = $this->messages[$messageKey]
            ?? $this->messages[$rule]
            ?? $this->defaultMessage($rule);

        $this->errors->add($field, $this->replaceMessage($message, $field, $rule));
    }

    private function defaultMessage(string $rule): string
    {
        return match ($rule) {
            'required' => 'The :attribute field is required.',
            'email' => 'The :attribute must be a valid email address.',
            'min' => 'The :attribute is too short.',
            'max' => 'The :attribute is too long.',
            default => 'The :attribute is invalid.',
        };
    }

    private function replaceMessage(string $message, string $field, string $rule): string
    {
        if (isset($this->replacers[$rule])) {
            return (string) ($this->replacers[$rule])($message, $field, $rule, $this->attributes);
        }

        $attribute = $this->attributes[$field] ?? str_replace('_', ' ', $field);
        return str_replace(':attribute', $attribute, $message);
    }

    /**
     * @param array<string, string|array> $rules
     * @return array<string, array<int, string>>
     */
    private function normalizeRules(array $rules): array
    {
        $normalized = [];
        foreach ($rules as $field => $rule) {
            if (is_string($rule)) {
                $normalized[$field] = array_filter(explode('|', $rule));
            } elseif (is_array($rule)) {
                $normalized[$field] = array_map('strval', $rule);
            }
        }
        return $normalized;
    }
}
