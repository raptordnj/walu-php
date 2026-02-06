<?php

declare(strict_types=1);

namespace Walu\Core\Cache\Stores;

use Symfony\Component\Cache\Adapter\AdapterInterface;
use Walu\Core\Cache\CacheRepositoryTrait;
use Walu\Core\Cache\CacheStoreInterface;

final class SymfonyAdapterStore implements CacheStoreInterface
{
    use CacheRepositoryTrait;

    public function __construct(private AdapterInterface $adapter)
    {
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $item = $this->adapter->getItem($key);
        if (! $item->isHit()) {
            return $default;
        }

        return $item->get();
    }

    public function put(string $key, mixed $value, int $ttl = 0): bool
    {
        $item = $this->adapter->getItem($key);
        $item->set($value);
        if ($ttl > 0) {
            $item->expiresAfter($ttl);
        }
        return $this->adapter->save($item);
    }

    public function delete(string $key): bool
    {
        return $this->adapter->deleteItem($key);
    }

    public function clear(): bool
    {
        return $this->adapter->clear();
    }

    public function has(string $key): bool
    {
        return $this->adapter->getItem($key)->isHit();
    }

    public function remember(string $key, int $ttl, callable $callback): mixed
    {
        $item = $this->adapter->getItem($key);
        if ($item->isHit()) {
            return $item->get();
        }

        $value = $callback();
        $item->set($value);
        if ($ttl > 0) {
            $item->expiresAfter($ttl);
        }
        $this->adapter->save($item);
        return $value;
    }
}
