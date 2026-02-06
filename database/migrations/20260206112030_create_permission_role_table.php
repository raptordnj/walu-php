<?php

declare(strict_types=1);

final class CreatePermissionRoleTable
{
    public function up(PDO $pdo): void
    {
        $driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);

        if ($driver === 'pgsql') {
            $sql = "CREATE TABLE IF NOT EXISTS permission_role (
                permission_id BIGINT NOT NULL,
                role_id BIGINT NOT NULL,
                PRIMARY KEY (permission_id, role_id)
            )";
        } elseif ($driver === 'sqlite') {
            $sql = "CREATE TABLE IF NOT EXISTS permission_role (
                permission_id INTEGER NOT NULL,
                role_id INTEGER NOT NULL,
                PRIMARY KEY (permission_id, role_id)
            )";
        } else {
            $sql = "CREATE TABLE IF NOT EXISTS permission_role (
                permission_id BIGINT UNSIGNED NOT NULL,
                role_id BIGINT UNSIGNED NOT NULL,
                PRIMARY KEY (permission_id, role_id),
                INDEX permission_role_role_id (role_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        }

        $pdo->exec($sql);
    }

    public function down(PDO $pdo): void
    {
        $pdo->exec('DROP TABLE IF EXISTS permission_role');
    }
}
