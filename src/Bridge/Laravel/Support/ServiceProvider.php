<?php

declare(strict_types=1);

namespace Walu\Bridge\Laravel\Support;

use Walu\Bridge\Laravel\Contracts\Container\Container;

abstract class ServiceProvider
{
    protected Container $app;
    /** @var array<string, array<int, string>> */
    protected static array $publishes = [];
    /** @var array<string, array<int, string>> */
    protected static array $publishesGroups = [];

    public function __construct(Container $app)
    {
        $this->app = $app;
    }

    public function register(): void
    {
    }

    public function boot(): void
    {
    }

    /**
     * @return array<int, string>
     */
    public function provides(): array
    {
        return [];
    }

    /**
     * @return array<int, string>
     */
    public function when(): array
    {
        return [];
    }

    public function setApplication(Container $app): void
    {
        $this->app = $app;
    }

    protected function mergeConfigFrom(string $path, string $key): void
    {
        if (! is_file($path)) {
            return;
        }

        $config = \Walu\Core\Config::getInstance();
        $base = $config->get($key, []);
        $value = require $path;

        if (! is_array($value)) {
            return;
        }

        $config->set($key, array_replace_recursive($base, $value));
    }

    protected function loadRoutesFrom(string $path): void
    {
        if (! is_file($path)) {
            return;
        }

        $router = $this->app->make(\Walu\Core\Router::class);
        require $path;
    }

    protected function loadViewsFrom(string $path, string $namespace): void
    {
        if (! is_dir($path)) {
            return;
        }

        $view = $this->app->make(\Walu\Core\View::class);
        $view->addNamespace($namespace, $path);
    }

    protected function loadTranslationsFrom(string $path, string $namespace): void
    {
        if (! is_dir($path)) {
            return;
        }

        $translator = $this->app->make(\Walu\Core\Translation\Translator::class);
        $translator->addNamespace($namespace, $path);
    }

    protected function loadJsonTranslationsFrom(string $path): void
    {
        if (! is_dir($path)) {
            return;
        }
    }

    protected function loadMigrationsFrom(string $path): void
    {
        if (! is_dir($path)) {
            return;
        }
    }

    protected function publishes(array $paths, ?string $group = null): void
    {
        static::$publishes[static::class] = array_merge(static::$publishes[static::class] ?? [], $paths);
        if ($group !== null) {
            static::$publishesGroups[$group] = array_merge(static::$publishesGroups[$group] ?? [], $paths);
        }
    }

    protected function publishesMigrations(array $paths, ?string $group = null): void
    {
        $this->publishes($paths, $group ?? 'migrations');
    }

    protected function commands(array $commands): void
    {
        // No-op: commands are registered via config/console.php in Walu.
    }
}
