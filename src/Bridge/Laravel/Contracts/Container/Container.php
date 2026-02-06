<?php

declare(strict_types=1);

namespace Walu\Bridge\Laravel\Contracts\Container;

use Psr\Container\ContainerInterface;

interface Container extends ContainerInterface
{
    public function bound(string $abstract): bool;

    public function bind(string $abstract, callable|string|null $concrete = null, bool $shared = false): void;

    public function bindIf(string $abstract, callable|string|null $concrete = null, bool $shared = false): void;

    public function singleton(string $abstract, callable|string|null $concrete = null): void;

    public function singletonIf(string $abstract, callable|string|null $concrete = null): void;

    public function instance(string $abstract, object $instance): void;

    public function make(string $abstract, array $parameters = []): object;

    public function call(callable|string $callback, array $parameters = [], ?string $defaultMethod = null): mixed;

    public function alias(string $abstract, string $alias): void;

    public function tag(string|array $abstracts, string|array $tags): void;

    /**
     * @return array<int, object>
     */
    public function tagged(string $tag): array;

    public function factory(string $abstract): callable;

    public function resolved(string $abstract): bool;

    public function flush(): void;
}
