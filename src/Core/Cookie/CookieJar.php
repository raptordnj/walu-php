<?php

declare(strict_types=1);

namespace Walu\Core\Cookie;

use Symfony\Component\HttpFoundation\Cookie;

final class CookieJar
{
    /** @var array<int, Cookie> */
    private array $queued = [];

    public function make(
        string $name,
        string $value = '',
        int $minutes = 0,
        string $path = '/',
        ?string $domain = null,
        bool $secure = false,
        bool $httpOnly = true,
        bool $raw = false,
        ?string $sameSite = 'lax'
    ): Cookie {
        $expires = $minutes > 0 ? time() + ($minutes * 60) : 0;
        return Cookie::create($name, $value, $expires, $path, $domain, $secure, $httpOnly, $raw, $sameSite);
    }

    public function forget(string $name): Cookie
    {
        return Cookie::create($name)->withValue('')->withExpires(1);
    }

    public function queue(Cookie $cookie): void
    {
        $this->queued[] = $cookie;
    }

    /**
     * @return array<int, Cookie>
     */
    public function getQueuedCookies(): array
    {
        return $this->queued;
    }
}
