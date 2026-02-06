<?php

declare(strict_types=1);

return [
    'driver' => env('HASH_DRIVER', 'bcrypt'),
    'bcrypt' => [
        'rounds' => (int) env('BCRYPT_ROUNDS', 12),
    ],
    'argon' => [
        'memory' => (int) env('ARGON_MEMORY', 1024),
        'threads' => (int) env('ARGON_THREADS', 2),
        'time' => (int) env('ARGON_TIME', 2),
    ],
];
