<?php

declare(strict_types=1);

namespace Walu\Core\Cache;

use Walu\Bridge\Laravel\Contracts\Cache\Factory as CacheFactory;
use Walu\Bridge\Laravel\Contracts\Cache\Repository as CacheRepository;
use Walu\Core\Cache\Stores\FileStore;
use Walu\Core\Cache\Stores\MemcacheStore;
use Walu\Core\Cache\Stores\MemcachedStore;
use Walu\Core\Cache\Stores\RedisStore;
use Walu\Core\Cache\Stores\SymfonyAdapterStore;
use Walu\Core\Config;
use Walu\Core\Exceptions\ContainerException;

final class CacheManager implements CacheFactory, CacheRepository
{
    private array $stores = [];

    public function __construct(private Config $config)
    {
    }

    public function store(?string $name = null): CacheStoreInterface
    {
        $name = $name ?? (string) $this->config->get('cache.default', 'file');

        if (isset($this->stores[$name])) {
            return $this->stores[$name];
        }

        $store = $this->config->get('cache.stores.' . $name);
        if (! is_array($store)) {
            throw new ContainerException("Cache store {$name} is not configured.");
        }

        $driver = $store['driver'] ?? $name;
        $prefix = (string) $this->config->get('cache.prefix', 'walu_cache');

        $instance = $this->buildStore($driver, $store, $prefix);

        $this->stores[$name] = $instance;

        return $instance;
    }

    public function driver(?string $name = null): CacheStoreInterface
    {
        return $this->store($name);
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->store()->get($key, $default);
    }

    public function put(string $key, mixed $value, int $ttl = 0): bool
    {
        return $this->store()->put($key, $value, $ttl);
    }

    public function forever(string $key, mixed $value): bool
    {
        return $this->put($key, $value, 0);
    }

    public function remember(string $key, int $ttl, callable $callback): mixed
    {
        return $this->store()->remember($key, $ttl, $callback);
    }

    public function rememberForever(string $key, callable $callback): mixed
    {
        return $this->store()->remember($key, 0, $callback);
    }

    public function has(string $key): bool
    {
        return $this->store()->has($key);
    }

    public function delete(string $key): bool
    {
        return $this->store()->delete($key);
    }

    public function pull(string $key, mixed $default = null): mixed
    {
        $value = $this->get($key, $default);
        $this->delete($key);
        return $value;
    }

    public function forget(string $key): bool
    {
        return $this->delete($key);
    }

    public function clear(): bool
    {
        return $this->store()->clear();
    }

    public function tags(array|string $names): self
    {
        return $this;
    }

    public function increment(string $key, int $value = 1): int
    {
        $current = (int) $this->get($key, 0);
        $current += $value;
        $this->put($key, $current, 0);
        return $current;
    }

    public function decrement(string $key, int $value = 1): int
    {
        $current = (int) $this->get($key, 0);
        $current -= $value;
        $this->put($key, $current, 0);
        return $current;
    }

    private function buildStore(string $driver, array $store, string $prefix): CacheStoreInterface
    {
        if (class_exists(\Symfony\Component\Cache\Adapter\FilesystemAdapter::class)) {
            $adapter = match ($driver) {
                'file' => new \Symfony\Component\Cache\Adapter\FilesystemAdapter(
                    $prefix,
                    0,
                    (string) ($store['path'] ?? BASE_PATH . '/storage/cache/data')
                ),
                'redis' => $this->createRedisAdapter($store, $prefix),
                'memcached' => $this->createMemcachedAdapter($store, $prefix),
                default => null,
            };

            if ($adapter !== null) {
                return new SymfonyAdapterStore($adapter);
            }
        }

        return match ($driver) {
            'file' => new FileStore((string) ($store['path'] ?? BASE_PATH . '/storage/cache/data'), $prefix),
            'redis' => new RedisStore($store, $prefix),
            'memcached' => new MemcachedStore($store, $prefix),
            'memcache' => new MemcacheStore($store, $prefix),
            default => throw new ContainerException("Cache driver {$driver} is not supported."),
        };
    }

    private function createRedisAdapter(array $store, string $prefix): \Symfony\Component\Cache\Adapter\AdapterInterface
    {
        $host = $store['host'] ?? '127.0.0.1';
        $port = $store['port'] ?? 6379;
        $db = $store['database'] ?? 0;
        $password = $store['password'] ?? null;
        $scheme = $store['scheme'] ?? 'redis';
        $timeout = $store['timeout'] ?? 1.5;
        $auth = $password ? ':' . $password . '@' : '';
        $dsn = sprintf('%s://%s%s:%s/%s', $scheme, $auth, $host, $port, $db);

        $client = \Symfony\Component\Cache\Adapter\RedisAdapter::createConnection($dsn, [
            'timeout' => (float) $timeout,
        ]);
        return new \Symfony\Component\Cache\Adapter\RedisAdapter($client, $prefix);
    }

    private function createMemcachedAdapter(array $store, string $prefix): \Symfony\Component\Cache\Adapter\AdapterInterface
    {
        if (! class_exists(\Memcached::class)) {
            throw new ContainerException('Memcached extension is not loaded.');
        }

        $client = new \Memcached($store['persistent_id'] ?? null);

        if ($client->getServerList() === []) {
            $servers = $store['servers'] ?? [['127.0.0.1', 11211, 100]];
            $client->addServers($servers);
        }

        if (! empty($store['options']) && is_array($store['options'])) {
            foreach ($store['options'] as $option => $value) {
                $client->setOption($option, $value);
            }
        }

        return new \Symfony\Component\Cache\Adapter\MemcachedAdapter($client, $prefix);
    }

    public function __call(string $name, array $arguments): mixed
    {
        return $this->store()->{$name}(...$arguments);
    }
}
