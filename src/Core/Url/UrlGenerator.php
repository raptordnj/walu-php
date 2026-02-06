<?php

declare(strict_types=1);

namespace Walu\Core\Url;

use Walu\Core\Config;

final class UrlGenerator
{
    /** @var array<string, string> */
    private array $namedRoutes = [];

    public function __construct(private Config $config)
    {
        $routes = $this->config->get('routes.named', []);
        if (is_array($routes)) {
            $this->namedRoutes = $routes;
        }
    }

    public function register(string $name, string $path): void
    {
        $this->namedRoutes[$name] = $path;
    }

    public function to(string $path, bool $secure = false): string
    {
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        $base = (string) $this->config->get('app.url', '');
        if ($base === '') {
            return '/' . ltrim($path, '/');
        }

        if ($secure) {
            $base = preg_replace('#^http://#i', 'https://', $base) ?? $base;
        }

        return rtrim($base, '/') . '/' . ltrim($path, '/');
    }

    public function secure(string $path = '/'): string
    {
        return $this->to($path, true);
    }

    public function current(): string
    {
        $request = request();
        if ($request instanceof \Walu\Core\Request) {
            return $this->to($request->path());
        }
        return $this->to('/');
    }

    public function previous(): string
    {
        return (string) ($_SERVER['HTTP_REFERER'] ?? $this->to('/'));
    }

    public function asset(string $path, bool $secure = false): string
    {
        return $this->to($path, $secure);
    }

    public function route(string $name, array $parameters = [], bool $absolute = true): string
    {
        $path = $this->namedRoutes[$name] ?? $name;
        foreach ($parameters as $key => $value) {
            $path = str_replace('{' . $key . '}', (string) $value, $path);
            $path = str_replace('{' . $key . '?}', (string) $value, $path);
        }

        return $absolute ? $this->to($path) : '/' . ltrim($path, '/');
    }
}
