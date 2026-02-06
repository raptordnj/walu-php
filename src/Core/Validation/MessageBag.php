<?php

declare(strict_types=1);

namespace Walu\Core\Validation;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Contracts\Support\MessageBag as MessageBagContract;
use Countable;

final class MessageBag implements MessageBagContract
{
    /** @var array<string, array<int, string>> */
    private array $messages;

    private string $format = ':message';

    /**
     * @param array<string, array<int, string>> $messages
     */
    public function __construct(array $messages = [])
    {
        $this->messages = $messages;
    }

    public function keys(): array
    {
        return array_keys($this->messages);
    }

    public function add($key, $message): self
    {
        $this->messages[(string) $key][] = (string) $message;
        return $this;
    }

    public function merge($messages): self
    {
        if ($messages instanceof \Illuminate\Contracts\Support\MessageProvider) {
            $messages = $messages->getMessageBag()->getMessages();
        }

        foreach ((array) $messages as $key => $items) {
            foreach ((array) $items as $item) {
                $this->add((string) $key, (string) $item);
            }
        }

        return $this;
    }

    public function has($key): bool
    {
        foreach ((array) $key as $item) {
            if (! empty($this->messages[(string) $item])) {
                return true;
            }
        }
        return false;
    }

    public function first($key = null, $format = null): string
    {
        $format = $format ?? $this->format;
        $messages = $key === null ? $this->all($format) : $this->get((string) $key, $format);
        return $messages[0] ?? '';
    }

    public function get($key, $format = null): array
    {
        $format = $format ?? $this->format;
        $messages = $this->messages[(string) $key] ?? [];

        return array_map(fn ($message) => str_replace(':message', $message, $format), $messages);
    }

    public function all($format = null): array
    {
        $format = $format ?? $this->format;
        $all = [];
        foreach ($this->messages as $key => $messages) {
            foreach ($messages as $message) {
                $all[] = str_replace(':message', $message, $format);
            }
        }
        return $all;
    }

    public function forget($key): self
    {
        unset($this->messages[(string) $key]);
        return $this;
    }

    public function getMessages(): array
    {
        return $this->messages;
    }

    public function getFormat(): string
    {
        return $this->format;
    }

    public function setFormat($format = ':message'): self
    {
        $this->format = (string) $format;
        return $this;
    }

    public function isEmpty(): bool
    {
        return $this->messages === [];
    }

    public function isNotEmpty(): bool
    {
        return $this->messages !== [];
    }

    public function toArray(): array
    {
        return $this->getMessages();
    }

    public function count(): int
    {
        return count($this->all());
    }
}
