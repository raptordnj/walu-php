<?php

declare(strict_types=1);

return [
    'base_url' => env('HTTP_BASE_URL', ''),
    'defaults' => [
        'timeout' => (float) env('HTTP_TIMEOUT', 30),
        'max_duration' => (float) env('HTTP_MAX_DURATION', 0),
    ],
    'options' => [
        'verify_peer' => env('HTTP_VERIFY_PEER', true),
        'verify_host' => env('HTTP_VERIFY_HOST', true),
    ],
];
