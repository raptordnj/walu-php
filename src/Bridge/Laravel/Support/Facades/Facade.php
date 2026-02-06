<?php

declare(strict_types=1);

namespace Walu\Bridge\Laravel\Support\Facades;

use RuntimeException;
use Walu\Bridge\Laravel\Contracts\Container\Container;

abstract class Facade
{
    protected static ?Container $app = null;

    /** @var array<string, object> */
    protected static array $resolvedInstance = [];

    public static function setFacadeApplication(Container $app): void
    {
        static::$app = $app;
    }

    protected static function getFacadeRoot(): object
    {
        $name = static::getFacadeAccessor();
        if (isset(static::$resolvedInstance[$name])) {
            return static::$resolvedInstance[$name];
        }

        if (! static::$app) {
            throw new RuntimeException('Facade application not set.');
        }

        $instance = static::$app->make($name);
        static::$resolvedInstance[$name] = $instance;

        return $instance;
    }

    public static function clearResolvedInstance(?string $name = null): void
    {
        if ($name === null) {
            static::$resolvedInstance = [];
            return;
        }

        unset(static::$resolvedInstance[$name]);
    }

    public static function __callStatic(string $method, array $arguments): mixed
    {
        $instance = static::getFacadeRoot();
        return $instance->{$method}(...$arguments);
    }

    abstract protected static function getFacadeAccessor(): string;
}
