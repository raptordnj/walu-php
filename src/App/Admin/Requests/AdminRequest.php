<?php

declare(strict_types=1);

namespace App\Admin\Requests;

use Walu\Core\Request;

abstract class AdminRequest
{
    protected array $errors = [];
    protected array $validated = [];

    public function __construct(protected Request $request)
    {
    }

    abstract protected function rules(): array;

    public function validate(): bool
    {
        $this->errors = [];
        $data = $this->request->all();
        $rules = $this->rules();

        foreach ($rules as $field => $ruleSet) {
            $ruleList = is_array($ruleSet) ? $ruleSet : explode('|', (string) $ruleSet);
            $value = $data[$field] ?? null;

            foreach ($ruleList as $rule) {
                $parts = explode(':', $rule, 2);
                $name = $parts[0];
                $arg = $parts[1] ?? null;

                if ($name === 'required' && ($value === null || $value === '')) {
                    $this->addError($field, "{$field} is required.");
                }

                if ($name === 'email' && $value !== null && $value !== '' && ! filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->addError($field, "{$field} must be a valid email.");
                }

                if ($name === 'max' && $value !== null && $arg !== null && mb_strlen((string) $value) > (int) $arg) {
                    $this->addError($field, "{$field} must be at most {$arg} characters.");
                }

                if ($name === 'min' && $value !== null && $arg !== null && mb_strlen((string) $value) < (int) $arg) {
                    $this->addError($field, "{$field} must be at least {$arg} characters.");
                }

                if ($name === 'array' && $value !== null && ! is_array($value)) {
                    $this->addError($field, "{$field} must be an array.");
                }
            }
        }

        if ($this->errors !== []) {
            return false;
        }

        $this->validated = $data;
        return true;
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function data(): array
    {
        return $this->validated;
    }

    private function addError(string $field, string $message): void
    {
        $this->errors[$field][] = $message;
    }
}
