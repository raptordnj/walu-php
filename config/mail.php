<?php

declare(strict_types=1);

return [
    'default' => env('MAIL_MAILER', 'log'),
    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
        'name' => env('MAIL_FROM_NAME', env('APP_NAME', 'Walu')),
    ],
    'mailers' => [
        'log' => [
            'driver' => 'log',
        ],
    ],
];
