<?php

declare(strict_types=1);

namespace Walu\Core\Filesystem;

use RuntimeException;

final class FileManager
{
    public function exists(string $path): bool
    {
        return file_exists($path);
    }

    public function get(string $path): string
    {
        if (! is_file($path)) {
            throw new RuntimeException("File not found: {$path}");
        }
        return (string) file_get_contents($path);
    }

    public function put(string $path, string $contents): int|false
    {
        $dir = dirname($path);
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        return file_put_contents($path, $contents);
    }

    public function delete(string|array $paths): bool
    {
        $paths = (array) $paths;
        $ok = true;
        foreach ($paths as $path) {
            if (is_file($path) && ! unlink($path)) {
                $ok = false;
            }
        }
        return $ok;
    }

    public function copy(string $from, string $to): bool
    {
        $dir = dirname($to);
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        return copy($from, $to);
    }

    public function move(string $from, string $to): bool
    {
        $dir = dirname($to);
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        return rename($from, $to);
    }

    public function basename(string $path): string
    {
        return basename($path);
    }

    public function dirname(string $path): string
    {
        return dirname($path);
    }

    public function size(string $path): int
    {
        return (int) filesize($path);
    }

    public function files(string $directory): array
    {
        if (! is_dir($directory)) {
            return [];
        }

        $items = [];
        foreach (new \DirectoryIterator($directory) as $item) {
            if ($item->isDot()) {
                continue;
            }
            if ($item->isFile()) {
                $items[] = $item->getPathname();
            }
        }
        return $items;
    }

    public function directories(string $directory): array
    {
        if (! is_dir($directory)) {
            return [];
        }

        $items = [];
        foreach (new \DirectoryIterator($directory) as $item) {
            if ($item->isDot()) {
                continue;
            }
            if ($item->isDir()) {
                $items[] = $item->getPathname();
            }
        }
        return $items;
    }

    public function isFile(string $path): bool
    {
        return is_file($path);
    }

    public function isDirectory(string $path): bool
    {
        return is_dir($path);
    }

    public function mimeType(string $path): string
    {
        return (string) (mime_content_type($path) ?: 'application/octet-stream');
    }
}
