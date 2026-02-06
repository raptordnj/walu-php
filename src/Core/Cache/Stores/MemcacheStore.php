<?php

declare(strict_types=1);

namespace Walu\Core\Cache\Stores;

use Memcache;
use Walu\Core\Cache\CacheRepositoryTrait;
use Walu\Core\Cache\CacheStoreInterface;
use Walu\Core\Exceptions\ContainerException;

final class MemcacheStore implements CacheStoreInterface
{
    use CacheRepositoryTrait;

    private Memcache $client;
    private string $prefix;

    public function __construct(array $config, string $prefix)
    {
        if (! class_exists(Memcache::class)) {
            throw new ContainerException('Memcache extension is not loaded.');
        }

        $this->client = new Memcache();
        $servers = $config['servers'] ?? [['127.0.0.1', 11211, 100]];

        foreach ($servers as $server) {
            $host = $server[0] ?? '127.0.0.1';
            $port = $server[1] ?? 11211;
            $weight = $server[2] ?? 0;
            $this->client->addServer($host, $port, true, $weight);
        }

        $this->prefix = $prefix . ':';
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $value = $this->client->get($this->prefix . $key);
        return $value === false ? $default : $value;
    }

    public function put(string $key, mixed $value, int $ttl = 0): bool
    {
        return $this->client->set($this->prefix . $key, $value, 0, $ttl);
    }

    public function delete(string $key): bool
    {
        return $this->client->delete($this->prefix . $key);
    }

    public function clear(): bool
    {
        return $this->client->flush();
    }

    public function has(string $key): bool
    {
        return $this->client->get($this->prefix . $key) !== false;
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
