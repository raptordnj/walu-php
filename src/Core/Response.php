<?php

declare(strict_types=1);

namespace Walu\Core;

use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class Response extends SymfonyResponse
{
    public function status(int $status): self
    {
        $this->setStatusCode($status);
        return $this;
    }

    public function header(string $name, string $value, bool $replace = true): self
    {
        $this->headers->set($name, $value, $replace);
        return $this;
    }

    /**
     * PSR-7 style immutability helper.
     */
    public function withHeader(string $name, string|array $value): self
    {
        $clone = clone $this;
        $clone->headers->set($name, $value, true);
        return $clone;
    }

    public function body(string $body): self
    {
        $this->setContent($body);
        return $this;
    }

    public function getBody(): string
    {
        return (string) $this->getContent();
    }

    public static function html(string $body, int $status = 200): self
    {
        return new self($body, $status, ['Content-Type' => 'text/html; charset=UTF-8']);
    }

    public static function json(array $data, int $status = 200): self
    {
        $body = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '';
        return new self($body, $status, ['Content-Type' => 'application/json; charset=UTF-8']);
    }

    public static function redirect(string $url, int $status = 302): self
    {
        return new self('', $status, ['Location' => $url]);
    }
}
