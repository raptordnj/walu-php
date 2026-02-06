<?php

declare(strict_types=1);

namespace Walu\Bridge\Laravel\Mail;

final class SentMessage
{
    /** @var array<string, mixed> */
    public array $payload;

    /**
     * @param array<string, mixed> $payload
     */
    public function __construct(array $payload)
    {
        $this->payload = $payload;
    }
}
