<?php

declare(strict_types=1);

final class CreatePermissionUserTable
{
    public function up(PDO $pdo): void
    {
        $driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);

        if ($driver === 'pgsql') {
            $sql = "CREATE TABLE IF NOT EXISTS permission_user (
                permission_id BIGINT NOT NULL,
                user_id BIGINT NOT NULL,
                PRIMARY KEY (permission_id, user_id)
            )";
        } elseif ($driver === 'sqlite') {
            $sql = "CREATE TABLE IF NOT EXISTS permission_user (
                permission_id INTEGER NOT NULL,
                user_id INTEGER NOT NULL,
                PRIMARY KEY (permission_id, user_id)
            )";
        } else {
            $sql = "CREATE TABLE IF NOT EXISTS permission_user (
                permission_id BIGINT UNSIGNED NOT NULL,
                user_id BIGINT UNSIGNED NOT NULL,
                PRIMARY KEY (permission_id, user_id),
                INDEX permission_user_user_id (user_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        }

        $pdo->exec($sql);
    }

    public function down(PDO $pdo): void
    {
        $pdo->exec('DROP TABLE IF EXISTS permission_user');
    }
}
