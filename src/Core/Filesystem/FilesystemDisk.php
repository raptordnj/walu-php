<?php

declare(strict_types=1);

namespace Walu\Core\Filesystem;

use Illuminate\Contracts\Filesystem\Filesystem as FilesystemContract;
use InvalidArgumentException;
use RuntimeException;
use SplFileInfo;
use Traversable;

final class FilesystemDisk implements FilesystemContract
{
    public function __construct(
        private string $root,
        private string $url = ''
    ) {
    }

    public function path(string $path): string
    {
        $path = ltrim($path, '/');
        return rtrim($this->root, '/') . '/' . $path;
    }

    public function exists($path): bool
    {
        return file_exists($this->path((string) $path));
    }

    public function get($path): string
    {
        $full = $this->path((string) $path);
        if (! is_file($full)) {
            throw new RuntimeException("File not found: {$path}");
        }
        return (string) file_get_contents($full);
    }

    public function put($path, $contents, $options = []): bool
    {
        $full = $this->path((string) $path);
        $dir = dirname($full);
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        return file_put_contents($full, (string) $contents) !== false;
    }

    public function putFile($path, $file, $options = [])
    {
        $name = $file instanceof SplFileInfo ? $file->getFilename() : basename((string) $file);
        return $this->putFileAs($path, $file, $name, $options);
    }

    public function putFileAs($path, $file, $name, $options = [])
    {
        $directory = trim((string) $path, '/');
        $target = $directory === '' ? (string) $name : $directory . '/' . $name;
        $source = $this->resolveFilePath($file);
        $full = $this->path($target);
        $dir = dirname($full);
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        return copy($source, $full) ? $target : false;
    }

    public function delete($paths): bool
    {
        $paths = (array) $paths;
        $deleted = true;
        foreach ($paths as $path) {
            $full = $this->path((string) $path);
            if (is_file($full) && ! unlink($full)) {
                $deleted = false;
            }
        }
        return $deleted;
    }

    public function copy($from, $to): bool
    {
        $target = $this->path((string) $to);
        $dir = dirname($target);
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        return copy($this->path((string) $from), $target);
    }

    public function move($from, $to): bool
    {
        $target = $this->path((string) $to);
        $dir = dirname($target);
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        return rename($this->path((string) $from), $target);
    }

    public function size($path): int
    {
        return (int) filesize($this->path((string) $path));
    }

    public function lastModified($path): int
    {
        return (int) filemtime($this->path((string) $path));
    }

    public function files($directory = null, $recursive = false): array
    {
        return $this->listFiles((string) ($directory ?? ''), (bool) $recursive, true);
    }

    public function allFiles($directory = null): array
    {
        return $this->listFiles((string) ($directory ?? ''), true, true);
    }

    public function directories($directory = null, $recursive = false): array
    {
        return $this->listFiles((string) ($directory ?? ''), (bool) $recursive, false);
    }

    public function allDirectories($directory = null): array
    {
        return $this->listFiles((string) ($directory ?? ''), true, false);
    }

    public function makeDirectory($path): bool
    {
        $full = $this->path((string) $path);
        if (is_dir($full)) {
            return true;
        }
        return mkdir($full, 0775, true);
    }

    public function deleteDirectory($directory): bool
    {
        $full = $this->path((string) $directory);
        if (! is_dir($full)) {
            return true;
        }
        $this->deleteDirectoryRecursive($full);
        return true;
    }

    public function url(string $path): string
    {
        if ($this->url === '') {
            return $this->path($path);
        }
        return rtrim($this->url, '/') . '/' . ltrim($path, '/');
    }

    private function resolveFilePath(mixed $file): string
    {
        if ($file instanceof SplFileInfo) {
            return $file->getPathname();
        }

        if (is_string($file) && is_file($file)) {
            return $file;
        }

        if (is_object($file) && method_exists($file, 'getPathname')) {
            return (string) $file->getPathname();
        }

        throw new InvalidArgumentException('Invalid file provided.');
    }

    private function listFiles(string $directory, bool $recursive, bool $files): array
    {
        $base = rtrim($this->path($directory), '/');
        if (! is_dir($base)) {
            return [];
        }

        $items = [];
        if ($recursive) {
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($base, \FilesystemIterator::SKIP_DOTS),
                \RecursiveIteratorIterator::SELF_FIRST
            );

            foreach ($iterator as $item) {
                if ($files && $item->isFile()) {
                    $items[] = $this->relativePath($item->getPathname());
                }
                if (! $files && $item->isDir()) {
                    $items[] = $this->relativePath($item->getPathname());
                }
            }

            return array_values(array_unique($items));
        }

        foreach (new \DirectoryIterator($base) as $item) {
            if ($item->isDot()) {
                continue;
            }
            if ($files && $item->isFile()) {
                $items[] = $this->relativePath($item->getPathname());
            }
            if (! $files && $item->isDir()) {
                $items[] = $this->relativePath($item->getPathname());
            }
        }

        return $items;
    }

    private function relativePath(string $full): string
    {
        $root = rtrim($this->root, '/') . '/';
        return ltrim(str_replace($root, '', $full), '/');
    }

    private function deleteDirectoryRecursive(string $directory): void
    {
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($directory, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($iterator as $item) {
            if ($item->isDir()) {
                rmdir($item->getPathname());
            } else {
                unlink($item->getPathname());
            }
        }

        rmdir($directory);
    }
}
