<?php

declare(strict_types=1);

namespace Walu\Support;

final class Str
{
    public static function studly(string $value): string
    {
        $value = str_replace(['-', '_'], ' ', $value);
        $value = ucwords(strtolower($value));
        return str_replace(' ', '', $value);
    }

    public static function camel(string $value): string
    {
        $studly = self::studly($value);
        return lcfirst($studly);
    }
}
