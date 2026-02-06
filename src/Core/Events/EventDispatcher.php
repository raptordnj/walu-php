<?php

declare(strict_types=1);

namespace Walu\Core\Events;

use Illuminate\Contracts\Events\Dispatcher as DispatcherContract;
use Walu\Core\Container;

final class EventDispatcher implements DispatcherContract
{
    /** @var array<string, array<int, mixed>> */
    private array $listeners = [];

    /** @var array<string, array<int, mixed>> */
    private array $queued = [];

    public function __construct(private Container $container)
    {
    }

    public function listen($events, $listener = null): void
    {
        if ($listener === null) {
            return;
        }

        foreach ((array) $events as $event) {
            $name = is_object($event) ? $event::class : (string) $event;
            $this->listeners[$name][] = $listener;
        }
    }

    public function hasListeners($eventName): bool
    {
        $name = is_object($eventName) ? $eventName::class : (string) $eventName;
        return ! empty($this->listeners[$name]) || ! empty($this->listeners['*']);
    }

    public function subscribe($subscriber): void
    {
        if (is_string($subscriber)) {
            $subscriber = $this->container->make($subscriber);
        }

        if (is_object($subscriber) && method_exists($subscriber, 'subscribe')) {
            $subscriber->subscribe($this);
        }
    }

    public function until($event, $payload = [])
    {
        return $this->dispatch($event, $payload, true);
    }

    public function dispatch($event, $payload = [], $halt = false)
    {
        $name = is_object($event) ? $event::class : (string) $event;
        $payload = is_object($event) ? [$event] : (array) $payload;

        $responses = [];

        foreach ($this->listeners['*'] ?? [] as $listener) {
            $response = $this->callListener($listener, $payload, $event);
            if ($halt && $response !== null) {
                return $response;
            }
            $responses[] = $response;
        }

        foreach ($this->listeners[$name] ?? [] as $listener) {
            $response = $this->callListener($listener, $payload, $event);
            if ($halt && $response !== null) {
                return $response;
            }
            $responses[] = $response;
        }

        return $halt ? null : $responses;
    }

    public function push($event, $payload = []): void
    {
        $name = is_object($event) ? $event::class : (string) $event;
        $this->queued[$name][] = [$event, $payload];
    }

    public function flush($event): array
    {
        $name = is_object($event) ? $event::class : (string) $event;
        $queued = $this->queued[$name] ?? [];
        unset($this->queued[$name]);

        $responses = [];
        foreach ($queued as [$queuedEvent, $payload]) {
            $responses[] = $this->dispatch($queuedEvent, $payload);
        }

        return $responses;
    }

    public function forget($event): void
    {
        $name = is_object($event) ? $event::class : (string) $event;
        unset($this->listeners[$name], $this->queued[$name]);
    }

    public function forgetPushed(): void
    {
        $this->queued = [];
    }

    private function callListener(mixed $listener, array $payload, mixed $event): mixed
    {
        if (is_string($listener)) {
            if (str_contains($listener, '@')) {
                [$class, $method] = explode('@', $listener, 2);
                $instance = $this->container->make($class);
                return $instance->{$method}(...$payload);
            }

            if (class_exists($listener)) {
                $instance = $this->container->make($listener);
                if (is_callable($instance)) {
                    return $instance(...$payload);
                }
                if (method_exists($instance, 'handle')) {
                    return $instance->handle(...$payload);
                }
            }
        }

        if (is_array($listener) && count($listener) === 2) {
            [$object, $method] = $listener;
            if (is_string($object) && class_exists($object)) {
                $object = $this->container->make($object);
            }
            return $object->{$method}(...$payload);
        }

        if (is_callable($listener)) {
            return $listener(...$payload);
        }

        return null;
    }
}
