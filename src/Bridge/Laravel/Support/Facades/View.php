<?php

declare(strict_types=1);

namespace Walu\Bridge\Laravel\Support\Facades;

use Walu\Core\View as WaluView;

final class View extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return WaluView::class;
    }
}
