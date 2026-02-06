<?php

declare(strict_types=1);

namespace Walu\Core\Filesystem;

use Illuminate\Contracts\Filesystem\Factory as FactoryContract;
use Illuminate\Contracts\Filesystem\Filesystem as FilesystemContract;
use Walu\Core\Config;
use Walu\Core\Exceptions\ContainerException;

final class FilesystemManager implements FactoryContract
{
    /** @var array<string, FilesystemDisk> */
    private array $disks = [];

    public function __construct(private Config $config)
    {
    }

    public function disk($name = null): FilesystemContract
    {
        $name = $name ?: (string) $this->config->get('filesystems.default', 'local');

        if (isset($this->disks[$name])) {
            return $this->disks[$name];
        }

        $config = $this->config->get('filesystems.disks.' . $name);
        if (! is_array($config)) {
            throw new ContainerException("Filesystem disk {$name} is not configured.");
        }

        $driver = $config['driver'] ?? 'local';
        if ($driver !== 'local') {
            throw new ContainerException("Filesystem driver {$driver} is not supported.");
        }

        $root = (string) ($config['root'] ?? BASE_PATH . '/storage/app');
        if (! is_dir($root)) {
            mkdir($root, 0775, true);
        }

        $url = (string) ($config['url'] ?? '');

        $disk = new FilesystemDisk($root, $url);
        $this->disks[$name] = $disk;

        return $disk;
    }

    public function cloud(): FilesystemContract
    {
        $cloud = (string) $this->config->get('filesystems.cloud', '');
        if ($cloud === '') {
            return $this->disk();
        }
        return $this->disk($cloud);
    }

    public function drive($name = null): FilesystemContract
    {
        return $this->disk($name);
    }

    public function __call(string $method, array $arguments): mixed
    {
        return $this->disk()->{$method}(...$arguments);
    }
}
