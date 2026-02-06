<?php

declare(strict_types=1);

namespace Walu\Bridge\Laravel\Support\Facades;

use Walu\Core\Config as WaluConfig;

final class Config extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return WaluConfig::class;
    }
}
