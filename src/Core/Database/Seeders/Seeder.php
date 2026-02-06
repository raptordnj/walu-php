<?php

declare(strict_types=1);

namespace Walu\Core\Database\Seeders;

use RuntimeException;
use Walu\Core\Container;

abstract class Seeder
{
    protected ?Container $container = null;

    public function setContainer(Container $container): void
    {
        $this->container = $container;
    }

    /**
     * @param string|array<int, string> $seeders
     */
    public function call(string|array $seeders): void
    {
        $list = is_array($seeders) ? $seeders : [$seeders];

        foreach ($list as $seederClass) {
            if (! class_exists($seederClass)) {
                throw new RuntimeException("Seeder {$seederClass} not found.");
            }

            $instance = $this->container?->make($seederClass) ?? new $seederClass();

            if ($instance instanceof self && $this->container) {
                $instance->setContainer($this->container);
            }

            if (! method_exists($instance, 'run')) {
                throw new RuntimeException("Seeder {$seederClass} has no run() method.");
            }

            $instance->run();
        }
    }

    abstract public function run(): void;
}
