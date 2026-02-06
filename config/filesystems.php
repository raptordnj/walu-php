<?php

declare(strict_types=1);

$baseUrl = env('APP_URL', 'http://localhost');

return [
    'default' => env('FILESYSTEM_DISK', 'local'),
    'cloud' => env('FILESYSTEM_CLOUD', ''),
    'disks' => [
        'local' => [
            'driver' => 'local',
            'root' => BASE_PATH . '/storage/app',
            'url' => '',
        ],
        'public' => [
            'driver' => 'local',
            'root' => BASE_PATH . '/storage/app/public',
            'url' => rtrim($baseUrl, '/') . '/storage',
        ],
    ],
];
