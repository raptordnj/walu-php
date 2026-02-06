<?php

declare(strict_types=1);

return [
    'defaults' => [
        'guard' => 'web',
    ],
    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
            'redirect' => '/login',
        ],
        'api' => [
            'driver' => 'token',
            'provider' => 'users',
            'header' => 'Authorization',
            'prefix' => 'Bearer ',
        ],
    ],
    'providers' => [
        'users' => [
            'model' => App\Models\User::class,
        ],
    ],
    'session' => [
        'key' => 'auth_user_id',
    ],
    'passwords' => [
        'algo' => PASSWORD_BCRYPT,
        'options' => [
            'cost' => 12,
        ],
    ],
    'tokens' => [
        'table' => env('AUTH_TOKENS_TABLE', 'personal_access_tokens'),
        'hash' => 'sha256',
        'abilities_key' => 'abilities',
    ],
];
