<?php

declare(strict_types=1);

namespace Walu\Core\Translation;

use Illuminate\Contracts\Translation\Translator as TranslatorContract;
use Walu\Core\Config;

final class Translator implements TranslatorContract
{
    private string $locale;
    /** @var array<string, string> */
    private array $namespaces = [];

    public function __construct(private Config $config)
    {
        $this->locale = (string) $this->config->get('app.locale', 'en');
    }

    public function get($key, array $replace = [], $locale = null): mixed
    {
        $locale = $locale ?: $this->locale;
        $line = $this->resolveLine((string) $key, $locale);

        if (! is_string($line)) {
            return $line;
        }

        return $this->makeReplacements($line, $replace);
    }

    public function choice($key, $number, array $replace = [], $locale = null): string
    {
        $line = (string) $this->get($key, $replace, $locale);
        $segments = explode('|', $line);

        $index = ((int) $number) === 1 ? 0 : 1;
        $selected = $segments[$index] ?? end($segments) ?: '';

        return $this->makeReplacements($selected, array_merge($replace, ['count' => $number]));
    }

    public function getLocale(): string
    {
        return $this->locale;
    }

    public function setLocale($locale): void
    {
        $this->locale = (string) $locale;
    }

    public function addNamespace(string $namespace, string $path): void
    {
        $this->namespaces[$namespace] = rtrim($path, '/');
    }

    private function resolveLine(string $key, string $locale): mixed
    {
        $jsonPath = BASE_PATH . '/resources/lang/' . $locale . '.json';
        if (is_file($jsonPath)) {
            $json = json_decode((string) file_get_contents($jsonPath), true);
            if (is_array($json) && array_key_exists($key, $json)) {
                return $json[$key];
            }
        }

        $basePath = BASE_PATH . '/resources/lang/' . $locale;
        if (str_contains($key, '::')) {
            [$namespace, $key] = explode('::', $key, 2);
            if (isset($this->namespaces[$namespace])) {
                $basePath = $this->namespaces[$namespace] . '/' . $locale;
            }
        }

        $segments = explode('.', $key);
        $file = array_shift($segments);
        if ($file === null) {
            return $key;
        }

        $path = $basePath . '/' . $file . '.php';
        if (! is_file($path)) {
            $fallback = (string) $this->config->get('app.fallback_locale', $this->locale);
            if ($fallback !== $locale) {
                return $this->resolveLine($key, $fallback);
            }
            return $key;
        }

        $lines = require $path;
        if (! is_array($lines)) {
            return $key;
        }

        $value = $lines;
        foreach ($segments as $segment) {
            if (! is_array($value) || ! array_key_exists($segment, $value)) {
                return $key;
            }
            $value = $value[$segment];
        }

        return $value;
    }

    private function makeReplacements(string $line, array $replace): string
    {
        foreach ($replace as $key => $value) {
            $line = str_replace(':' . $key, (string) $value, $line);
        }

        return $line;
    }
}
