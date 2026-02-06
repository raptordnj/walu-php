<?php

declare(strict_types=1);

namespace Walu\Core\Hash;

use Illuminate\Contracts\Hashing\Hasher as HasherContract;
use Walu\Core\Config;

final class Hasher implements HasherContract
{
    public function __construct(private Config $config)
    {
    }

    public function info($hashedValue): array
    {
        return password_get_info((string) $hashedValue);
    }

    public function make(#[\SensitiveParameter] $value, array $options = []): string
    {
        $driver = (string) $this->config->get('hash.driver', 'bcrypt');
        [$algo, $merged] = $this->resolveAlgo($driver, $options);

        $hash = password_hash((string) $value, $algo, $merged);
        if ($hash === false) {
            throw new \RuntimeException('Unable to hash the given value.');
        }

        return $hash;
    }

    public function check(#[\SensitiveParameter] $value, $hashedValue, array $options = []): bool
    {
        return password_verify((string) $value, (string) $hashedValue);
    }

    public function needsRehash($hashedValue, array $options = []): bool
    {
        $driver = (string) $this->config->get('hash.driver', 'bcrypt');
        [$algo, $merged] = $this->resolveAlgo($driver, $options);
        return password_needs_rehash((string) $hashedValue, $algo, $merged);
    }

    /**
     * @return array{0: string|int, 1: array}
     */
    private function resolveAlgo(string $driver, array $options): array
    {
        return match ($driver) {
            'argon2i' => [PASSWORD_ARGON2I, array_merge((array) $this->config->get('hash.argon', []), $options)],
            'argon2id' => [PASSWORD_ARGON2ID, array_merge((array) $this->config->get('hash.argon', []), $options)],
            default => [PASSWORD_BCRYPT, array_merge((array) $this->config->get('hash.bcrypt', []), $options)],
        };
    }
}
