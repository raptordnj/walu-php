<?php

declare(strict_types=1);

namespace Walu\Bridge\Laravel\Support\Facades;

final class Session extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'session';
    }
}
