<?php

declare(strict_types=1);

namespace Walu\Bridge\Laravel\Support\Facades;

use Walu\Core\Request as WaluRequest;

final class Request extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return WaluRequest::class;
    }
}
