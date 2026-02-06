<?php

declare(strict_types=1);

namespace Walu\Bridge\Laravel\Support\Facades;

use Walu\Core\Database;

final class DB extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        if (class_exists(\Illuminate\Database\DatabaseManager::class)) {
            return \Illuminate\Database\DatabaseManager::class;
        }

        return Database::class;
    }
}
