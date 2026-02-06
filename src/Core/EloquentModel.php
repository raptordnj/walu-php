<?php

declare(strict_types=1);

namespace Walu\Core;

use Illuminate\Database\Eloquent\Model as BaseModel;

abstract class EloquentModel extends BaseModel
{
    protected array $errors = [];

    public function validate(array $data): bool
    {
        $this->errors = [];
        $rules = $this->rules();
        $messages = $this->messages();

        foreach ($rules as $field => $ruleSet) {
            $ruleList = is_array($ruleSet) ? $ruleSet : explode('|', (string) $ruleSet);
            $value = $data[$field] ?? null;

            foreach ($ruleList as $rule) {
                $parts = explode(':', $rule, 2);
                $name = $parts[0];
                $arg = $parts[1] ?? null;

                if ($name === 'required' && ($value === null || $value === '')) {
                    $this->addError($field, $messages["{$field}.required"] ?? "{$field} is required.");
                }

                if ($name === 'max' && $value !== null && $arg !== null && mb_strlen((string) $value) > (int) $arg) {
                    $this->addError($field, $messages["{$field}.max"] ?? "{$field} must be at most {$arg} characters.");
                }

                if ($name === 'min' && $value !== null && $arg !== null && mb_strlen((string) $value) < (int) $arg) {
                    $this->addError($field, $messages["{$field}.min"] ?? "{$field} must be at least {$arg} characters.");
                }

                if ($name === 'email' && $value !== null && ! filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->addError($field, $messages["{$field}.email"] ?? "{$field} must be a valid email address.");
                }
            }
        }

        return $this->errors === [];
    }

    public function errors(): array
    {
        return $this->errors;
    }

    protected function rules(): array
    {
        return [];
    }

    protected function messages(): array
    {
        return [];
    }

    public function getTable(): string
    {
        if (! empty($this->table)) {
            return $this->table;
        }

        $class = static::class;
        $base = strtolower((string) preg_replace('/^.*\\\\/', '', $class));
        return $base . 's';
    }

    private function addError(string $field, string $message): void
    {
        $this->errors[$field][] = $message;
    }
}
