<?php

declare(strict_types=1);

namespace Walu\Core\Cache\Stores;

use Redis;
use Walu\Core\Cache\CacheRepositoryTrait;
use Walu\Core\Cache\CacheStoreInterface;
use Walu\Core\Exceptions\ContainerException;

final class RedisStore implements CacheStoreInterface
{
    use CacheRepositoryTrait;

    private Redis $client;

    public function __construct(array $config, string $prefix)
    {
        if (! class_exists(Redis::class)) {
            throw new ContainerException('Redis extension is not loaded.');
        }

        $host = $config['host'] ?? '127.0.0.1';
        $port = (int) ($config['port'] ?? 6379);
        $timeout = (float) ($config['timeout'] ?? 1.5);

        $this->client = new Redis();
        $this->client->connect($host, $port, $timeout);

        if (! empty($config['password'])) {
            $this->client->auth($config['password']);
        }

        if (isset($config['database'])) {
            $this->client->select((int) $config['database']);
        }

        $this->client->setOption(Redis::OPT_PREFIX, $prefix . ':');
        $this->client->setOption(Redis::OPT_SERIALIZER, Redis::SERIALIZER_PHP);
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $value = $this->client->get($key);
        return $value === false ? $default : $value;
    }

    public function put(string $key, mixed $value, int $ttl = 0): bool
    {
        if ($ttl > 0) {
            return (bool) $this->client->setex($key, $ttl, $value);
        }

        return (bool) $this->client->set($key, $value);
    }

    public function delete(string $key): bool
    {
        return $this->client->del($key) > 0;
    }

    public function clear(): bool
    {
        return (bool) $this->client->flushDB();
    }

    public function has(string $key): bool
    {
        return (bool) $this->client->exists($key);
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
