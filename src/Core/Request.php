<?php

declare(strict_types=1);

namespace Walu\Core;

use Symfony\Component\HttpFoundation\Request as SymfonyRequest;
use Walu\Bridge\Laravel\Validation\ValidationException;
use Walu\Core\Validation\ValidationFactory;

class Request extends SymfonyRequest
{
    private ?array $jsonPayload = null;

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

        $json = $this->json();
        if (is_array($json) && array_key_exists($key, $json)) {
            return $json[$key];
        }

        return $this->query->get($key, $default);
    }

    public function all(): array
    {
        return array_merge($this->query->all(), $this->request->all(), $this->json());
    }

    public function json(?string $key = null, mixed $default = null): mixed
    {
        $payload = $this->jsonPayload();
        if ($key === null) {
            return $payload;
        }

        return $payload[$key] ?? $default;
    }

    private function jsonPayload(): array
    {
        if ($this->jsonPayload !== null) {
            return $this->jsonPayload;
        }

        $contentType = (string) $this->headers->get('Content-Type', '');
        if (! str_contains($contentType, 'application/json')) {
            $this->jsonPayload = [];
            return $this->jsonPayload;
        }

        $raw = $this->getContent();
        if (! is_string($raw) || trim($raw) === '') {
            $this->jsonPayload = [];
            return $this->jsonPayload;
        }

        $decoded = json_decode($raw, true);
        $this->jsonPayload = is_array($decoded) ? $decoded : [];

        return $this->jsonPayload;
    }

    public function withPost(array $post): self
    {
        return $this->duplicate(null, $post);
    }

    public function withQuery(array $query): self
    {
        return $this->duplicate($query, null);
    }

    public function validate(array $rules, array $messages = [], array $attributes = []): array
    {
        /** @var ValidationFactory $factory */
        $factory = app(ValidationFactory::class);
        $validator = $factory->make($this->all(), $rules, $messages, $attributes);

        if ($validator->fails()) {
            if (function_exists('session')) {
                session()->put('_old_input', $this->all());
                session()->put('_errors', $validator->errors()->getMessages());
            }
            throw new ValidationException($validator);
        }

        if (function_exists('session')) {
            session()->forget('_old_input');
            session()->forget('_errors');
        }

        return $validator->validated();
    }
}
