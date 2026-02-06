<?php

declare(strict_types=1);

use App\Middleware\PoweredBy;
use App\Middleware\Authenticate;
use App\Middleware\AuthenticateApi;
use App\Middleware\RedirectIfAuthenticated;
use App\Middleware\RedirectIfMaintenance;
use App\Middleware\RequirePermission;
use App\Middleware\RequireRole;
use App\Middleware\TrimStrings;

return [
    'global' => [
        'trim',
        'powered',
        'maintenance',
    ],
    'aliases' => [
        'trim' => TrimStrings::class,
        'powered' => PoweredBy::class,
        'maintenance' => RedirectIfMaintenance::class,
        'auth' => Authenticate::class,
        'auth.api' => AuthenticateApi::class,
        'guest' => RedirectIfAuthenticated::class,
        'role' => RequireRole::class,
        'permission' => RequirePermission::class,
    ],
];
