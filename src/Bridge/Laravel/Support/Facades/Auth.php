<?php

declare(strict_types=1);

namespace Walu\Bridge\Laravel\Support\Facades;

use Walu\Core\Auth\AuthManager;

final class Auth extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return AuthManager::class;
    }
}
