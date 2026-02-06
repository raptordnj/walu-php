<?php

declare(strict_types=1);

namespace Walu\Core\Queue;

use Illuminate\Contracts\Queue\Factory as FactoryContract;

final class QueueManager implements FactoryContract
{
    public function __construct(private SyncQueue $queue)
    {
    }

    public function connection($name = null): SyncQueue
    {
        if ($name !== null) {
            $this->queue->setConnectionName((string) $name);
        }
        return $this->queue;
    }

    public function __call(string $method, array $arguments): mixed
    {
        return $this->queue->{$method}(...$arguments);
    }
}
