<?php

declare(strict_types=1);

namespace Walu\Bridge\Laravel\Contracts\Cache;

interface Repository
{
    public function get(string $key, mixed $default = null): mixed;

    public function put(string $key, mixed $value, int $ttl = 0): bool;

    public function forever(string $key, mixed $value): bool;

    public function remember(string $key, int $ttl, callable $callback): mixed;

    public function has(string $key): bool;

    public function delete(string $key): bool;

    public function forget(string $key): bool;

    public function clear(): bool;

    public function increment(string $key, int $value = 1): int;

    public function decrement(string $key, int $value = 1): int;
}
