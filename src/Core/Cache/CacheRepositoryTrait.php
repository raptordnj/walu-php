<?php

declare(strict_types=1);

namespace Walu\Core\Cache;

trait CacheRepositoryTrait
{
    public function forever(string $key, mixed $value): bool
    {
        return $this->put($key, $value, 0);
    }

    public function forget(string $key): bool
    {
        return $this->delete($key);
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
}
