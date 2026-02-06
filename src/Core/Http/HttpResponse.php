<?php

declare(strict_types=1);

namespace Walu\Core\Http;

use Symfony\Contracts\HttpClient\ResponseInterface;

final class HttpResponse
{
    public function __construct(private ResponseInterface $response)
    {
    }

    public function status(): int
    {
        return $this->response->getStatusCode();
    }

    public function ok(): bool
    {
        $status = $this->status();
        return $status >= 200 && $status < 300;
    }

    public function failed(): bool
    {
        return ! $this->ok();
    }

    public function body(): string
    {
        return (string) $this->response->getContent(false);
    }

    public function json(bool $assoc = true): mixed
    {
        $decoded = json_decode($this->body(), $assoc);
        return $decoded;
    }

    public function header(string $name): string|array|null
    {
        $headers = $this->response->getHeaders(false);
        $key = strtolower($name);

        foreach ($headers as $header => $values) {
            if (strtolower($header) === $key) {
                return count($values) === 1 ? $values[0] : $values;
            }
        }

        return null;
    }

    public function headers(): array
    {
        return $this->response->getHeaders(false);
    }

    public function throw(): self
    {
        if ($this->failed()) {
            $status = $this->status();
            $message = $this->body();
            $message = $message !== '' ? $message : "HTTP request failed with status {$status}.";
            throw new \RuntimeException($message, $status);
        }

        return $this;
    }

    public function raw(): ResponseInterface
    {
        return $this->response;
    }
}
