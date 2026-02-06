<?php

declare(strict_types=1);

namespace Walu\Core;

use Symfony\Component\HttpFoundation\Request as SymfonyRequest;

class Request extends SymfonyRequest
{
    public static function capture(): self
    {
        return self::createFromGlobals();
    }

    public function symfony(): SymfonyRequest
    {
        return $this;
    }

    public function method(): string
    {
        return $this->getMethod();
    }

    public function path(): string
    {
        $path = '/' . ltrim($this->getPathInfo(), '/');
        if ($path !== '/' && str_ends_with($path, '/')) {
            $path = rtrim($path, '/');
        }

        $basePath = (string) config('app.base_path', '');
        if ($basePath && str_starts_with($path, $basePath)) {
            $trimmed = substr($path, strlen($basePath));
            $path = $trimmed === '' ? '/' : $trimmed;
        }

        return $path;
    }

    public function query(?string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return $this->query->all();
        }

        return $this->query->get($key, $default);
    }

    public function post(?string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return $this->request->all();
        }

        return $this->request->get($key, $default);
    }

    public function header(?string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return $this->headers->all();
        }

        return $this->headers->get($key, $default);
    }

    public function cookie(?string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return $this->cookies->all();
        }

        return $this->cookies->get($key, $default);
    }

    public function input(string $key, mixed $default = null): mixed
    {
        if ($this->request->has($key)) {
            return $this->request->get($key);
        }

        return $this->query->get($key, $default);
    }

    public function all(): array
    {
        return array_merge($this->query->all(), $this->request->all());
    }

    public function withPost(array $post): self
    {
        return $this->duplicate(null, $post);
    }

    public function withQuery(array $query): self
    {
        return $this->duplicate($query, null);
    }
}
