<?php

declare(strict_types=1);

namespace Walu\Bridge\Laravel\Contracts\Foundation;

use Walu\Bridge\Laravel\Contracts\Container\Container;

interface Application extends Container
{
    public function version(): string;

    public function basePath(string $path = ''): string;

    public function appPath(string $path = ''): string;

    public function configPath(string $path = ''): string;

    public function storagePath(string $path = ''): string;

    public function resourcePath(string $path = ''): string;

    public function publicPath(string $path = ''): string;

    public function databasePath(string $path = ''): string;

    public function environment(string ...$environments): string|bool;

    public function runningInConsole(): bool;

    public function isDownForMaintenance(): bool;
}
