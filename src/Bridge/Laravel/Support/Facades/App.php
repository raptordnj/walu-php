<?php

declare(strict_types=1);

namespace Walu\Bridge\Laravel\Support\Facades;

use Walu\Core\App as WaluApp;

final class App extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return WaluApp::class;
    }
}
