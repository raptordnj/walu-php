<?php

declare(strict_types=1);

namespace Walu\Core;

use Walu\Bridge\Laravel\Contracts\Config\Repository as ConfigRepository;

final class Config implements ConfigRepository
{
    private array $items = [];
    private static ?self $instance = null;

    public static function load(string $configDir): self
    {
        $config = new self();
        $skip = ['routes.php', 'services.php'];
        foreach (glob(rtrim($configDir, '/'). '/*.php') as $file) {
            if (in_array(basename($file), $skip, true)) {
                continue;
            }
            $key = basename($file, '.php');
            $value = require $file;
            if (is_array($value)) {
                $config->items[$key] = $value;
            }
        }

        self::$instance = $config;

        return $config;
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        if ($key === '') {
            return $this->items;
        }

        $segments = explode('.', $key);
        $value = $this->items;

        foreach ($segments as $segment) {
            if (! is_array($value) || ! array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }

        return $value;
    }

    public function set(string $key, mixed $value): void
    {
        $segments = explode('.', $key);
        $target = &$this->items;

        foreach ($segments as $segment) {
            if (! isset($target[$segment]) || ! is_array($target[$segment])) {
                $target[$segment] = [];
            }
            $target = &$target[$segment];
        }

        $target = $value;
    }

    public function has(string $key): bool
    {
        if ($key === '') {
            return false;
        }

        $segments = explode('.', $key);
        $value = $this->items;

        foreach ($segments as $segment) {
            if (! is_array($value) || ! array_key_exists($segment, $value)) {
                return false;
            }
            $value = $value[$segment];
        }

        return true;
    }

    public function all(): array
    {
        return $this->items;
    }
}
