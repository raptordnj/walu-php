<?php

declare(strict_types=1);

namespace Walu\Bridge\Laravel\Support\Facades;

final class Http extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'http';
    }
}
