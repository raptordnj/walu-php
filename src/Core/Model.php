<?php

declare(strict_types=1);

namespace Walu\Core;

use PDO;

abstract class Model
{
    protected string $table = '';
    protected string $primaryKey = 'id';
    protected array $fillable = [];
    protected array $errors = [];

    public function __construct(protected Database $db)
    {
    }

    public function all(): array
    {
        $stmt = $this->db->pdo()->query('SELECT * FROM ' . $this->tableName());
        return $stmt->fetchAll();
    }

    public function find(int|string $id): ?array
    {
        $stmt = $this->db->pdo()->prepare('SELECT * FROM ' . $this->tableName() . ' WHERE ' . $this->primaryKey . ' = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(array $data): int
    {
        $data = $this->filterFillable($data);
        $columns = array_keys($data);
        $placeholders = array_map(fn ($col) => ':' . $col, $columns);

        $sql = 'INSERT INTO ' . $this->tableName() . ' (' . implode(', ', $columns) . ') VALUES (' . implode(', ', $placeholders) . ')';
        $stmt = $this->db->pdo()->prepare($sql);

        foreach ($data as $key => $value) {
            $type = is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
            $stmt->bindValue(':' . $key, $value, $type);
        }

        $stmt->execute();

        return (int) $this->db->pdo()->lastInsertId();
    }

    public function update(int|string $id, array $data): bool
    {
        $data = $this->filterFillable($data);
        $assignments = [];
        foreach ($data as $column => $value) {
            $assignments[] = $column . ' = :' . $column;
        }

        $sql = 'UPDATE ' . $this->tableName() . ' SET ' . implode(', ', $assignments) . ' WHERE ' . $this->primaryKey . ' = :id';
        $stmt = $this->db->pdo()->prepare($sql);
        $data['id'] = $id;

        foreach ($data as $key => $value) {
            $type = is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
            $stmt->bindValue(':' . $key, $value, $type);
        }

        return $stmt->execute();
    }

    public function delete(int|string $id): bool
    {
        $stmt = $this->db->pdo()->prepare('DELETE FROM ' . $this->tableName() . ' WHERE ' . $this->primaryKey . ' = :id');
        return $stmt->execute(['id' => $id]);
    }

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

    protected function tableName(): string
    {
        if ($this->table !== '') {
            return $this->table;
        }

        $class = static::class;
        $base = strtolower((string) preg_replace('/^.*\\\\/', '', $class));
        return $base . 's';
    }

    protected function filterFillable(array $data): array
    {
        if ($this->fillable === []) {
            return $data;
        }

        return array_intersect_key($data, array_flip($this->fillable));
    }

    private function addError(string $field, string $message): void
    {
        $this->errors[$field][] = $message;
    }
}
