<?php

declare(strict_types=1);

namespace Walu\Core\Database\Migrations;

use RuntimeException;
use Walu\Core\Database;
use Walu\Support\Str;

final class Migrator
{
    private MigrationRepository $repository;

    public function __construct(
        private Database $database,
        private string $path,
        private string $table
    ) {
        $this->repository = new MigrationRepository($this->database->pdo(), $this->table);
    }

    /**
     * @return string[]
     */
    public function migrate(?string $path = null): array
    {
        $this->repository->ensureTable();

        $files = $this->getMigrationFiles($this->resolvePath($path));
        $applied = $this->repository->applied();
        $batch = $this->repository->lastBatchNumber() + 1;
        $ran = [];

        foreach ($files as $name => $file) {
            if (in_array($name, $applied, true)) {
                continue;
            }

            $instance = $this->resolveMigration($file, $name);
            if (! method_exists($instance, 'up')) {
                throw new RuntimeException("Migration {$name} does not have an up() method.");
            }

            $instance->up($this->database->pdo());
            $this->repository->log($name, $batch);
            $ran[] = $name;
        }

        return $ran;
    }

    /**
     * @return string[]
     */
    public function rollback(int $steps = 1, ?string $path = null): array
    {
        $this->repository->ensureTable();

        $batches = $this->repository->lastBatches($steps);
        if ($batches === []) {
            return [];
        }

        $files = $this->getMigrationFiles($this->resolvePath($path));
        $migrations = $this->repository->migrationsForBatches($batches);
        $rolled = [];

        foreach ($migrations as $migration) {
            $name = $migration['migration'];
            if (! isset($files[$name])) {
                throw new RuntimeException("Migration file not found for {$name}.");
            }

            $instance = $this->resolveMigration($files[$name], $name);
            if (! method_exists($instance, 'down')) {
                throw new RuntimeException("Migration {$name} does not have a down() method.");
            }

            $instance->down($this->database->pdo());
            $this->repository->delete($name);
            $rolled[] = $name;
        }

        return $rolled;
    }

    /**
     * @return array<int, array{migration: string, status: string, batch: int|null}>
     */
    public function status(?string $path = null): array
    {
        $this->repository->ensureTable();

        $files = $this->getMigrationFiles($this->resolvePath($path));
        $applied = $this->repository->all();
        $appliedMap = [];

        foreach ($applied as $row) {
            $appliedMap[$row['migration']] = (int) $row['batch'];
        }

        $rows = [];
        foreach ($files as $name => $file) {
            $batch = $appliedMap[$name] ?? null;
            $rows[] = [
                'migration' => $name,
                'status' => $batch !== null ? 'Ran' : 'Pending',
                'batch' => $batch,
            ];
        }

        return $rows;
    }

    /**
     * @return array<string, string>
     */
    private function getMigrationFiles(string $path): array
    {
        if (! is_dir($path)) {
            throw new RuntimeException("Migrations directory not found: {$path}");
        }

        $files = glob(rtrim($path, '/') . '/*.php') ?: [];
        sort($files, SORT_STRING);

        $map = [];
        foreach ($files as $file) {
            $name = basename($file, '.php');
            $map[$name] = $file;
        }

        return $map;
    }

    private function resolveMigration(string $file, string $name): object
    {
        require_once $file;

        $class = $this->classFromName($name);
        if (! class_exists($class)) {
            throw new RuntimeException("Migration class {$class} not found in {$file}.");
        }

        return new $class();
    }

    private function classFromName(string $name): string
    {
        $parts = explode('_', $name, 2);
        if (count($parts) === 2 && ctype_digit($parts[0])) {
            $name = $parts[1];
        }

        return Str::studly($name);
    }

    private function resolvePath(?string $path): string
    {
        if ($path === null || $path === '') {
            return $this->path;
        }

        if (str_starts_with($path, '/')) {
            return $path;
        }

        return rtrim(BASE_PATH, '/') . '/' . ltrim($path, '/');
    }
}
