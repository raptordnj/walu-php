<?php

declare(strict_types=1);

return [
    'default' => env('CACHE_DRIVER', 'file'),
    'prefix' => env('CACHE_PREFIX', 'walu_cache'),
    'stores' => [
        'file' => [
            'driver' => 'file',
            'path' => BASE_PATH . '/storage/cache/data',
        ],
        'redis' => [
            'driver' => 'redis',
            'scheme' => env('REDIS_SCHEME', 'redis'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'port' => env('REDIS_PORT', 6379),
            'database' => env('REDIS_DB', 0),
            'password' => env('REDIS_PASSWORD', null),
            'timeout' => env('REDIS_TIMEOUT', 1.5),
        ],
        'memcached' => [
            'driver' => 'memcached',
            'persistent_id' => env('MEMCACHED_PERSISTENT_ID', null),
            'servers' => [
                [env('MEMCACHED_HOST', '127.0.0.1'), env('MEMCACHED_PORT', 11211), 100],
            ],
            'options' => [],
        ],
        'memcache' => [
            'driver' => 'memcache',
            'servers' => [
                [env('MEMCACHE_HOST', '127.0.0.1'), env('MEMCACHE_PORT', 11211), 100],
            ],
        ],
    ],
];
