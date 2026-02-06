<?php

declare(strict_types=1);

namespace Walu\Core\Auth;

use Walu\Core\Config;
use Walu\Core\Database;
use Walu\Core\Exceptions\AuthorizationException;

final class Sentinel
{
    public function __construct(
        private AuthManager $auth,
        private Database $database,
        private Config $config
    ) {
    }

    public function check(): bool
    {
        return $this->auth->check();
    }

    public function userId(): int|string|null
    {
        return $this->auth->id();
    }

    public function guard(): string
    {
        return (string) $this->config->get('auth.defaults.guard', 'web');
    }

    public function roles(): array
    {
        $userId = $this->userId();
        if ($userId === null) {
            return [];
        }

        $guard = $this->guard();
        $sql = 'SELECT r.slug FROM roles r
                INNER JOIN role_user ru ON ru.role_id = r.id
                WHERE ru.user_id = :user_id AND r.guard_name = :guard';

        try {
            $stmt = $this->database->pdo()->prepare($sql);
            $stmt->execute(['user_id' => $userId, 'guard' => $guard]);
            return array_map(static fn ($row) => (string) $row['slug'], $stmt->fetchAll(\PDO::FETCH_ASSOC));
        } catch (\Throwable) {
            return [];
        }
    }

    public function permissions(): array
    {
        $userId = $this->userId();
        if ($userId === null) {
            return [];
        }

        $guard = $this->guard();
        $sql = 'SELECT p.slug FROM permissions p
                INNER JOIN permission_user pu ON pu.permission_id = p.id
                WHERE pu.user_id = :user_id AND p.guard_name = :guard
                UNION
                SELECT p.slug FROM permissions p
                INNER JOIN permission_role pr ON pr.permission_id = p.id
                INNER JOIN role_user ru ON ru.role_id = pr.role_id
                WHERE ru.user_id = :user_id AND p.guard_name = :guard';

        try {
            $stmt = $this->database->pdo()->prepare($sql);
            $stmt->execute(['user_id' => $userId, 'guard' => $guard]);

            return array_values(array_unique(array_map(
                static fn ($row) => (string) $row['slug'],
                $stmt->fetchAll(\PDO::FETCH_ASSOC)
            )));
        } catch (\Throwable) {
            return [];
        }
    }

    public function hasRole(string $role): bool
    {
        $roles = $this->roles();
        foreach ($roles as $candidate) {
            if ($this->matches($candidate, $role) || $this->matches($role, $candidate)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param array<int, string>|string $permissions
     */
    public function hasPermission(array|string $permissions): bool
    {
        $list = is_array($permissions) ? $permissions : [$permissions];
        $owned = $this->permissions();

        foreach ($list as $required) {
            foreach ($owned as $candidate) {
                if ($this->matches($candidate, $required) || $this->matches($required, $candidate)) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * @param array<int, string>|string $permissions
     */
    public function authorize(array|string $permissions): void
    {
        if (! $this->hasPermission($permissions)) {
            throw new AuthorizationException('Forbidden');
        }
    }

    private function matches(string $pattern, string $value): bool
    {
        if ($pattern === $value) {
            return true;
        }

        if (! str_contains($pattern, '*')) {
            return false;
        }

        $regex = '/^' . str_replace('\*', '.*', preg_quote($pattern, '/')) . '$/i';
        return (bool) preg_match($regex, $value);
    }
}
