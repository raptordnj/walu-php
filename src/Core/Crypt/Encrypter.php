<?php

declare(strict_types=1);

namespace Walu\Core\Crypt;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Contracts\Encryption\EncryptException;
use Illuminate\Contracts\Encryption\Encrypter as EncrypterContract;
use Walu\Core\Config;

final class Encrypter implements EncrypterContract
{
    /** @var array<int, string> */
    private array $previousKeys = [];

    private string $key;

    private string $cipher;

    public function __construct(private Config $config)
    {
        $this->cipher = (string) $this->config->get('app.cipher', 'AES-256-CBC');
        $this->key = $this->parseKey((string) $this->config->get('app.key', ''));
        $previous = $this->config->get('app.previous_keys', []);
        if (is_string($previous)) {
            $previous = array_filter(array_map('trim', explode(',', $previous)));
        }
        foreach ((array) $previous as $item) {
            $this->previousKeys[] = $this->parseKey((string) $item);
        }
    }

    public function encrypt(#[\SensitiveParameter] $value, $serialize = true): string
    {
        $payload = $serialize ? serialize($value) : (string) $value;

        $iv = random_bytes(openssl_cipher_iv_length($this->cipher));
        $encrypted = openssl_encrypt($payload, $this->cipher, $this->key, 0, $iv);

        if ($encrypted === false) {
            throw new EncryptException('Encryption failed.');
        }

        $ivEncoded = base64_encode($iv);
        $mac = hash_hmac('sha256', $ivEncoded . $encrypted, $this->key);

        return base64_encode(json_encode([
            'iv' => $ivEncoded,
            'value' => $encrypted,
            'mac' => $mac,
        ], JSON_UNESCAPED_SLASHES));
    }

    public function decrypt($payload, $unserialize = true): mixed
    {
        $payload = $this->decodePayload((string) $payload);

        foreach ($this->allKeys() as $key) {
            if (! $this->validMac($payload, $key)) {
                continue;
            }

            $iv = base64_decode($payload['iv'], true);
            if ($iv === false) {
                throw new DecryptException('Invalid IV value.');
            }

            $decrypted = openssl_decrypt($payload['value'], $this->cipher, $key, 0, $iv);
            if ($decrypted === false) {
                throw new DecryptException('Decryption failed.');
            }

            return $unserialize ? unserialize($decrypted) : $decrypted;
        }

        throw new DecryptException('Invalid MAC.');
    }

    public function getKey(): string
    {
        return $this->key;
    }

    public function getAllKeys(): array
    {
        return $this->allKeys();
    }

    public function getPreviousKeys(): array
    {
        return $this->previousKeys;
    }

    private function decodePayload(string $payload): array
    {
        $decoded = json_decode((string) base64_decode($payload, true), true);
        if (! is_array($decoded) || ! isset($decoded['iv'], $decoded['value'], $decoded['mac'])) {
            throw new DecryptException('Invalid payload.');
        }

        return $decoded;
    }

    private function validMac(array $payload, string $key): bool
    {
        $calculated = hash_hmac('sha256', $payload['iv'] . $payload['value'], $key);
        return hash_equals($payload['mac'], $calculated);
    }

    private function parseKey(string $key): string
    {
        $key = trim($key);
        if (str_starts_with($key, 'base64:')) {
            $decoded = base64_decode(substr($key, 7), true);
            if ($decoded === false) {
                throw new EncryptException('Invalid base64 key.');
            }
            return $decoded;
        }

        if ($key === '') {
            $generated = random_bytes(32);
            return $generated;
        }

        if (strlen($key) !== 32) {
            $key = hash('sha256', $key, true);
        }

        return $key;
    }

    /**
     * @return array<int, string>
     */
    private function allKeys(): array
    {
        return array_merge([$this->key], $this->previousKeys);
    }
}
