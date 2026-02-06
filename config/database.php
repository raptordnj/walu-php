<?php

declare(strict_types=1);

return [
    'driver' => env('DB_DRIVER', 'mysql'),
    'host' => env('DB_HOST', '127.0.0.1'),
    'port' => env('DB_PORT', '3306'),
    'database' => env('DB_DATABASE', 'walu'),
    'username' => env('DB_USERNAME', 'root'),
    'password' => env('DB_PASSWORD', ''),
    'charset' => env('DB_CHARSET', 'utf8mb4'),
    'collation' => env('DB_COLLATION', 'utf8mb4_unicode_ci'),
    'prefix' => env('DB_PREFIX', ''),
    'strict' => env('DB_STRICT', true),
    'engine' => env('DB_ENGINE', null),
    'schema' => env('DB_SCHEMA', 'public'),
    'sslmode' => env('DB_SSLMODE', 'prefer'),
    'options' => [],
    'migrations_table' => env('DB_MIGRATIONS_TABLE', 'migrations'),
    'migrations_path' => BASE_PATH . '/database/migrations',
    'seeders_path' => BASE_PATH . '/database/seeders',
];
