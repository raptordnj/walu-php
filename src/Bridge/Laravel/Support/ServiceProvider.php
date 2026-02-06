<?php

declare(strict_types=1);

namespace Walu\Bridge\Laravel\Support;

use Walu\Bridge\Laravel\Contracts\Container\Container;

abstract class ServiceProvider
{
    protected Container $app;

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
}
