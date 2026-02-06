<?php

declare(strict_types=1);

namespace Walu\Core;

final class Env
{
    private static array $vars = [];

    public static function load(string $path): void
    {
        if (! is_file($path)) {
            return;
        }

        if (class_exists(\Symfony\Component\Dotenv\Dotenv::class)) {
            $dotenv = new \Symfony\Component\Dotenv\Dotenv();
            $dotenv->usePutenv(true)->loadEnv($path);
            self::$vars = array_merge(self::$vars, $_ENV);
            return;
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }

            [$name, $value] = array_pad(explode('=', $line, 2), 2, null);
            if ($name === null) {
                continue;
            }

            $name = trim($name);
            $value = $value !== null ? trim($value) : '';

            if (str_starts_with($value, '"') && str_ends_with($value, '"')) {
                $value = substr($value, 1, -1);
            }

            self::$vars[$name] = $value;
            $_ENV[$name] = $value;
            putenv($name . '=' . $value);
        }
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        if (array_key_exists($key, self::$vars)) {
            return self::$vars[$key];
        }

        $value = getenv($key);
        if ($value === false) {
            return $default;
        }

        $lower = strtolower($value);
        if (in_array($lower, ['true', 'false'], true)) {
            return $lower === 'true';
        }

        if (is_numeric($value)) {
            return $value + 0;
        }

        return $value;
    }
}
