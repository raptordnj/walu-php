<?php

declare(strict_types=1);

namespace Walu\Core;

final class Route
{
    private string $regex;
    private array $variables = [];

    public function __construct(
        private array $methods,
        private string $path,
        private mixed $handler,
        private array $middleware = [],
        private bool $caseInsensitive = false
    ) {
        $this->compile();
    }

    public function methods(): array
    {
        return $this->methods;
    }

    public function path(): string
    {
        return $this->path;
    }

    public function handler(): mixed
    {
        return $this->handler;
    }

    public function middleware(): array
    {
        return $this->middleware;
    }

    public function matches(string $method, string $path): ?RouteMatch
    {
        if (! in_array($method, $this->methods, true) && ! in_array('ANY', $this->methods, true)) {
            return null;
        }

        if (! preg_match($this->regex, $path, $matches)) {
            return null;
        }

        $params = [];
        foreach ($this->variables as $name) {
            if (array_key_exists($name, $matches)) {
                $params[$name] = $matches[$name];
            }
        }

        return new RouteMatch($this, $params);
    }

    private function compile(): void
    {
        $path = '/' . trim($this->path, '/');
        if ($path === '//') {
            $path = '/';
        }

        if ($path === '/') {
            $this->regex = '#^/?$#' . ($this->caseInsensitive ? 'i' : '') . 'u';
            return;
        }

        $segments = explode('/', trim($path, '/'));
        $regex = '^';

        foreach ($segments as $segment) {
            if (preg_match('/^\{(.+)\}$/', $segment, $m)) {
                $inside = $m[1];
                $optional = false;
                if (str_ends_with($inside, '?')) {
                    $optional = true;
                    $inside = substr($inside, 0, -1);
                }

                $name = $inside;
                $pattern = '[^/]+';

                if (str_contains($inside, ':')) {
                    [$name, $pattern] = explode(':', $inside, 2);
                }

                $this->variables[] = $name;
                $part = '(?P<' . $name . '>' . $pattern . ')';

                if ($optional) {
                    $regex .= '(?:/' . $part . ')?';
                } else {
                    $regex .= '/' . $part;
                }

                continue;
            }

            $regex .= '/' . preg_quote($segment, '#');
        }

        $regex .= '/?$';

        $flags = 'u';
        if ($this->caseInsensitive) {
            $flags .= 'i';
        }

        $this->regex = '#'. $regex . '#' . $flags;
    }
}
