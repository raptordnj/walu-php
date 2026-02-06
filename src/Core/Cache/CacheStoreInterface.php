<?php

declare(strict_types=1);

namespace Walu\Core\Cache;

use Walu\Bridge\Laravel\Contracts\Cache\Repository as CacheRepository;

interface CacheStoreInterface extends CacheRepository
{
    public function get(string $key, mixed $default = null): mixed;

    public function put(string $key, mixed $value, int $ttl = 0): bool;

    public function delete(string $key): bool;

    public function clear(): bool;

    public function has(string $key): bool;

    public function remember(string $key, int $ttl, callable $callback): mixed;
}
