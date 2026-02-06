<?php

declare(strict_types=1);

namespace Walu\Bridge\Laravel\Support\Facades;

use Walu\Core\Response as WaluResponse;

final class Response extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return WaluResponse::class;
    }
}
