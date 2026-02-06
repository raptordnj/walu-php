<?php

declare(strict_types=1);

namespace Walu\Core\Cache\Stores;

use Walu\Core\Cache\CacheRepositoryTrait;
use Walu\Core\Cache\CacheStoreInterface;

final class FileStore implements CacheStoreInterface
{
    use CacheRepositoryTrait;

    public function __construct(private string $path, private string $prefix)
    {
        if (! is_dir($this->path)) {
            mkdir($this->path, 0777, true);
        }
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $file = $this->filePath($key);
        if (! is_file($file)) {
            return $default;
        }

        $contents = file_get_contents($file);
        if ($contents === false) {
            return $default;
        }

        [$expires, $payload] = array_pad(explode("\n", $contents, 2), 2, null);
        $expiresAt = (int) ($expires ?? 0);

        if ($expiresAt !== 0 && time() >= $expiresAt) {
            @unlink($file);
            return $default;
        }

        return $payload !== null ? unserialize($payload) : $default;
    }

    public function put(string $key, mixed $value, int $ttl = 0): bool
    {
        $expiresAt = $ttl > 0 ? time() + $ttl : 0;
        $payload = $expiresAt . "\n" . serialize($value);
        return file_put_contents($this->filePath($key), $payload, LOCK_EX) !== false;
    }

    public function delete(string $key): bool
    {
        $file = $this->filePath($key);
        return ! is_file($file) || @unlink($file);
    }

    public function clear(): bool
    {
        $files = glob(rtrim($this->path, '/') . '/*.cache');
        if ($files === false) {
            return false;
        }

        $ok = true;
        foreach ($files as $file) {
            if (! @unlink($file)) {
                $ok = false;
            }
        }

        return $ok;
    }

    public function has(string $key): bool
    {
        return $this->get($key, null) !== null;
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

    private function filePath(string $key): string
    {
        $hash = sha1($this->prefix . ':' . $key);
        return rtrim($this->path, '/') . '/' . $hash . '.cache';
    }
}
