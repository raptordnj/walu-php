<?php

declare(strict_types=1);

return [
    'driver' => env('SESSION_DRIVER', 'file'),
    'lifetime' => env('SESSION_LIFETIME', 120),
    'expire_on_close' => env('SESSION_EXPIRE_ON_CLOSE', false),
    'cookie' => env('SESSION_COOKIE', 'walu_session'),
    'path' => env('SESSION_PATH', '/'),
    'domain' => env('SESSION_DOMAIN', null),
    'secure' => env('SESSION_SECURE', false),
    'http_only' => env('SESSION_HTTP_ONLY', true),
    'same_site' => env('SESSION_SAME_SITE', 'lax'),
    'files' => BASE_PATH . '/storage/sessions',
    'table' => env('SESSION_TABLE', 'sessions'),
    'prefix' => env('SESSION_PREFIX', 'walu_session:'),
    'redis' => [
        'host' => env('REDIS_HOST', '127.0.0.1'),
        'port' => env('REDIS_PORT', 6379),
        'database' => env('REDIS_DB', 0),
        'password' => env('REDIS_PASSWORD', null),
        'scheme' => env('REDIS_SCHEME', 'redis'),
        'timeout' => env('REDIS_TIMEOUT', 1.5),
    ],
    'memcached' => [
        'host' => env('MEMCACHED_HOST', '127.0.0.1'),
        'port' => env('MEMCACHED_PORT', 11211),
        'persistent_id' => env('MEMCACHED_PERSISTENT_ID', null),
        'options' => [],
    ],
];
