<?php

declare(strict_types=1);

namespace Walu\Core\Database\Migrations;

use PDO;

final class MigrationRepository
{
    public function __construct(
        private PDO $pdo,
        private string $table
    ) {
    }

    public function ensureTable(): void
    {
        $table = $this->quote($this->table);
        $driver = $this->pdo->getAttribute(PDO::ATTR_DRIVER_NAME);

        if ($driver === 'pgsql') {
            $sql = "CREATE TABLE IF NOT EXISTS {$table} (
                id SERIAL PRIMARY KEY,
                migration VARCHAR(255) NOT NULL,
                batch INTEGER NOT NULL,
                applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )";
        } elseif ($driver === 'sqlite') {
            $sql = "CREATE TABLE IF NOT EXISTS {$table} (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                migration TEXT NOT NULL,
                batch INTEGER NOT NULL,
                applied_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )";
        } else {
            $sql = "CREATE TABLE IF NOT EXISTS {$table} (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                migration VARCHAR(255) NOT NULL,
                batch INT NOT NULL,
                applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        }

        $this->pdo->exec($sql);
    }

    /**
     * @return string[]
     */
    public function applied(): array
    {
        $stmt = $this->pdo->query('SELECT migration FROM ' . $this->quote($this->table) . ' ORDER BY id ASC');
        if (! $stmt) {
            return [];
        }

        return $stmt->fetchAll(PDO::FETCH_COLUMN, 0) ?: [];
    }

    /**
     * @return array<int, array{migration: string, batch: int}>
     */
    public function all(): array
    {
        $stmt = $this->pdo->query('SELECT migration, batch FROM ' . $this->quote($this->table) . ' ORDER BY id ASC');
        if (! $stmt) {
            return [];
        }

        /** @var array<int, array{migration: string, batch: int}> $rows */
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        return $rows;
    }

    public function lastBatchNumber(): int
    {
        $stmt = $this->pdo->query('SELECT MAX(batch) AS batch FROM ' . $this->quote($this->table));
        $row = $stmt?->fetch(PDO::FETCH_ASSOC) ?: [];
        return (int) ($row['batch'] ?? 0);
    }

    /**
     * @return int[]
     */
    public function lastBatches(int $steps): array
    {
        $steps = max(1, $steps);
        $stmt = $this->pdo->prepare('SELECT DISTINCT batch FROM ' . $this->quote($this->table) . ' ORDER BY batch DESC LIMIT :limit');
        $stmt->bindValue(':limit', $steps, PDO::PARAM_INT);
        $stmt->execute();

        $batches = $stmt->fetchAll(PDO::FETCH_COLUMN, 0) ?: [];
        return array_map('intval', $batches);
    }

    /**
     * @param int[] $batches
     * @return array<int, array{migration: string, batch: int}>
     */
    public function migrationsForBatches(array $batches): array
    {
        if ($batches === []) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($batches), '?'));
        $sql = 'SELECT migration, batch FROM ' . $this->quote($this->table)
            . " WHERE batch IN ({$placeholders}) ORDER BY batch DESC, id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($batches);

        /** @var array<int, array{migration: string, batch: int}> $rows */
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        return $rows;
    }

    public function log(string $migration, int $batch): void
    {
        $sql = 'INSERT INTO ' . $this->quote($this->table) . ' (migration, batch) VALUES (:migration, :batch)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'migration' => $migration,
            'batch' => $batch,
        ]);
    }

    public function delete(string $migration): void
    {
        $sql = 'DELETE FROM ' . $this->quote($this->table) . ' WHERE migration = :migration';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'migration' => $migration,
        ]);
    }

    private function quote(string $identifier): string
    {
        $driver = $this->pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
        $quote = $driver === 'mysql' ? '`' : '"';
        return $quote . str_replace($quote, $quote . $quote, $identifier) . $quote;
    }
}
