<?php

declare(strict_types=1);

namespace Walu\Bridge\Laravel\Support\Facades;

final class Sentinel extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'sentinel';
    }
}
