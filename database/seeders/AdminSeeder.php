<?php

declare(strict_types=1);

namespace Database\Seeders;

use Walu\Core\Database;
use Walu\Core\Database\Seeders\Seeder;
use App\Admin\Enums\AdminPermission;
use App\Admin\Enums\AdminRole;

final class AdminSeeder extends Seeder
{
    public function run(): void
    {
        /** @var Database $db */
        $db = app(Database::class);
        $pdo = $db->pdo();
        $driver = $pdo->getAttribute(\PDO::ATTR_DRIVER_NAME);
        $quote = $driver === 'mysql' ? '`' : '"';

        $roles = [
            ['name' => 'Super Admin', 'slug' => AdminRole::SUPER_ADMIN->value],
            ['name' => 'Admin', 'slug' => AdminRole::ADMIN->value],
            ['name' => 'Manager', 'slug' => AdminRole::MANAGER->value],
            ['name' => 'Viewer', 'slug' => AdminRole::VIEWER->value],
        ];

        $permissions = array_map(
            static fn (AdminPermission $permission) => ['name' => ucwords(str_replace('.', ' ', $permission->value)), 'slug' => $permission->value],
            AdminPermission::cases()
        );

        $permissions[] = ['name' => 'Admin All', 'slug' => 'admin.*'];

        foreach ($roles as $role) {
            $this->insertIfMissing($pdo, 'roles', ['slug' => $role['slug'], 'guard_name' => 'web'], [
                'name' => $role['name'],
                'slug' => $role['slug'],
                'guard_name' => 'web',
                'description' => null,
            ], $quote);
        }

        foreach ($permissions as $permission) {
            $this->insertIfMissing($pdo, 'permissions', ['slug' => $permission['slug'], 'guard_name' => 'web'], [
                'name' => $permission['name'],
                'slug' => $permission['slug'],
                'guard_name' => 'web',
                'description' => null,
            ], $quote);
        }

        $superRoleId = $this->getId($pdo, 'roles', ['slug' => AdminRole::SUPER_ADMIN->value, 'guard_name' => 'web'], $quote);
        $adminRoleId = $this->getId($pdo, 'roles', ['slug' => AdminRole::ADMIN->value, 'guard_name' => 'web'], $quote);

        $allPermissionId = $this->getId($pdo, 'permissions', ['slug' => 'admin.*', 'guard_name' => 'web'], $quote);
        if ($superRoleId && $allPermissionId) {
            $this->insertIfMissing($pdo, 'permission_role', ['permission_id' => $allPermissionId, 'role_id' => $superRoleId], [
                'permission_id' => $allPermissionId,
                'role_id' => $superRoleId,
            ], $quote);
        }

        if ($adminRoleId) {
            foreach (AdminPermission::cases() as $permission) {
                $permissionId = $this->getId($pdo, 'permissions', ['slug' => $permission->value, 'guard_name' => 'web'], $quote);
                if (! $permissionId) {
                    continue;
                }

                $this->insertIfMissing($pdo, 'permission_role', ['permission_id' => $permissionId, 'role_id' => $adminRoleId], [
                    'permission_id' => $permissionId,
                    'role_id' => $adminRoleId,
                ], $quote);
            }
        }

        $firstUserId = $this->firstUserId($pdo);
        if ($firstUserId && $superRoleId) {
            $this->insertIfMissing($pdo, 'role_user', ['role_id' => $superRoleId, 'user_id' => $firstUserId], [
                'role_id' => $superRoleId,
                'user_id' => $firstUserId,
            ], $quote);
        }
    }

    private function insertIfMissing(\PDO $pdo, string $table, array $where, array $data, string $quote): void
    {
        if ($this->exists($pdo, $table, $where, $quote)) {
            return;
        }

        $columns = array_keys($data);
        $placeholders = array_map(static fn ($col) => ':' . $col, $columns);
        $sql = sprintf(
            'INSERT INTO %s (%s) VALUES (%s)',
            $quote . $table . $quote,
            implode(', ', array_map(static fn ($col) => $quote . $col . $quote, $columns)),
            implode(', ', $placeholders)
        );

        $stmt = $pdo->prepare($sql);
        $stmt->execute($data);
    }

    private function exists(\PDO $pdo, string $table, array $where, string $quote): bool
    {
        $conditions = [];
        foreach ($where as $column => $value) {
            $conditions[] = $quote . $column . $quote . ' = :' . $column;
        }

        $sql = sprintf(
            'SELECT 1 FROM %s WHERE %s LIMIT 1',
            $quote . $table . $quote,
            implode(' AND ', $conditions)
        );

        $stmt = $pdo->prepare($sql);
        $stmt->execute($where);

        return (bool) $stmt->fetchColumn();
    }

    private function getId(\PDO $pdo, string $table, array $where, string $quote): int|string|null
    {
        $conditions = [];
        foreach ($where as $column => $value) {
            $conditions[] = $quote . $column . $quote . ' = :' . $column;
        }

        $sql = sprintf(
            'SELECT id FROM %s WHERE %s LIMIT 1',
            $quote . $table . $quote,
            implode(' AND ', $conditions)
        );

        $stmt = $pdo->prepare($sql);
        $stmt->execute($where);
        $id = $stmt->fetchColumn();

        return $id === false ? null : $id;
    }

    private function firstUserId(\PDO $pdo): int|string|null
    {
        $stmt = $pdo->query('SELECT id FROM users ORDER BY id ASC LIMIT 1');
        $id = $stmt?->fetchColumn();
        return $id === false ? null : $id;
    }
}
