<?php

declare(strict_types=1);

namespace Walu\Core\Cache\Stores;

use Memcached;
use Walu\Core\Cache\CacheRepositoryTrait;
use Walu\Core\Cache\CacheStoreInterface;
use Walu\Core\Exceptions\ContainerException;

final class MemcachedStore implements CacheStoreInterface
{
    use CacheRepositoryTrait;

    private Memcached $client;

    public function __construct(array $config, string $prefix)
    {
        if (! class_exists(Memcached::class)) {
            throw new ContainerException('Memcached extension is not loaded.');
        }

        $this->client = new Memcached($config['persistent_id'] ?? null);

        if ($this->client->getServerList() === []) {
            $servers = $config['servers'] ?? [['127.0.0.1', 11211, 100]];
            $this->client->addServers($servers);
        }

        $this->client->setOption(Memcached::OPT_PREFIX_KEY, $prefix . ':');
        $this->client->setOption(Memcached::OPT_SERIALIZER, Memcached::SERIALIZER_PHP);

        if (! empty($config['options']) && is_array($config['options'])) {
            foreach ($config['options'] as $option => $value) {
                $this->client->setOption($option, $value);
            }
        }
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $value = $this->client->get($key);
        if ($this->client->getResultCode() === Memcached::RES_NOTFOUND) {
            return $default;
        }
        return $value;
    }

    public function put(string $key, mixed $value, int $ttl = 0): bool
    {
        return $this->client->set($key, $value, $ttl);
    }

    public function delete(string $key): bool
    {
        return $this->client->delete($key) || $this->client->getResultCode() === Memcached::RES_NOTFOUND;
    }

    public function clear(): bool
    {
        return $this->client->flush();
    }

    public function has(string $key): bool
    {
        $this->client->get($key);
        return $this->client->getResultCode() !== Memcached::RES_NOTFOUND;
    }

    public function remember(string $key, int $ttl, callable $callback): mixed
    {
        $value = $this->get($key, null);
        if ($value !== null) {
            return $value;
        }

        $value = $callback();
        $this->put($key, $value, $ttl);
        return $value;
    }
}
