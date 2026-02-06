<?php

declare(strict_types=1);

namespace Walu\Core\Bus;

use Illuminate\Contracts\Bus\Dispatcher as DispatcherContract;
use Walu\Core\Container;

final class Dispatcher implements DispatcherContract
{
    /** @var array<string, mixed> */
    private array $map = [];

    /** @var array<int, callable> */
    private array $pipes = [];

    public function __construct(private Container $container)
    {
    }

    public function dispatch($command)
    {
        return $this->dispatchNow($command);
    }

    public function dispatchSync($command, $handler = null)
    {
        return $this->dispatchNow($command, $handler);
    }

    public function dispatchNow($command, $handler = null)
    {
        $handler = $handler ?: $this->getCommandHandler($command);

        $pipeline = array_reduce(
            array_reverse($this->pipes),
            fn ($next, $pipe) => fn ($cmd) => $pipe($cmd, $next),
            fn ($cmd) => $this->callHandler($handler, $cmd)
        );

        return $pipeline($command);
    }

    public function hasCommandHandler($command): bool
    {
        return (bool) $this->getCommandHandler($command);
    }

    public function getCommandHandler($command): mixed
    {
        $class = is_object($command) ? $command::class : (string) $command;
        return $this->map[$class] ?? null;
    }

    public function pipeThrough(array $pipes): self
    {
        $this->pipes = $pipes;
        return $this;
    }

    public function map(array $map): self
    {
        $this->map = $map;
        return $this;
    }

    private function callHandler(mixed $handler, mixed $command): mixed
    {
        if ($handler === null) {
            if (is_callable($command)) {
                return $command();
            }
            if (is_object($command) && method_exists($command, 'handle')) {
                return $command->handle();
            }
            return null;
        }

        if (is_string($handler) && class_exists($handler)) {
            $handler = $this->container->make($handler);
        }

        if (is_callable($handler)) {
            return $handler($command);
        }

        if (is_object($handler) && method_exists($handler, 'handle')) {
            return $handler->handle($command);
        }

        return null;
    }
}
