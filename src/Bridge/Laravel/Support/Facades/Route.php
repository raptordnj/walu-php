<?php

declare(strict_types=1);

namespace Walu\Bridge\Laravel\Support\Facades;

use Walu\Core\Router;

final class Route extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return Router::class;
    }
}
