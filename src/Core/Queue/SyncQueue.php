<?php

declare(strict_types=1);

namespace Walu\Core\Queue;

use Illuminate\Contracts\Queue\Queue as QueueContract;
use Walu\Core\Container;

final class SyncQueue implements QueueContract
{
    private string $connection = 'sync';

    public function __construct(private Container $container)
    {
    }

    public function size($queue = null): int
    {
        return 0;
    }

    public function push($job, $data = '', $queue = null)
    {
        return $this->runJob($job, $data);
    }

    public function pushOn($queue, $job, $data = '')
    {
        return $this->runJob($job, $data);
    }

    public function pushRaw($payload, $queue = null, array $options = [])
    {
        return null;
    }

    public function later($delay, $job, $data = '', $queue = null)
    {
        return $this->runJob($job, $data);
    }

    public function laterOn($queue, $delay, $job, $data = '')
    {
        return $this->runJob($job, $data);
    }

    public function bulk($jobs, $data = '', $queue = null)
    {
        $results = [];
        foreach ((array) $jobs as $job) {
            $results[] = $this->runJob($job, $data);
        }
        return $results;
    }

    public function pop($queue = null)
    {
        return null;
    }

    public function getConnectionName(): string
    {
        return $this->connection;
    }

    public function setConnectionName($name): self
    {
        $this->connection = (string) $name;
        return $this;
    }

    private function runJob(mixed $job, mixed $data = null): mixed
    {
        if (is_string($job) && class_exists($job)) {
            $job = $this->container->make($job);
        }

        if (is_callable($job)) {
            return $job($data);
        }

        if (is_object($job) && method_exists($job, 'handle')) {
            return $job->handle($data);
        }

        return null;
    }
}
