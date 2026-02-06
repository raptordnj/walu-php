<?php

declare(strict_types=1);

namespace Walu\Core;

use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Database\Connection;
use Illuminate\Database\DatabaseManager;
use PDO;
use Walu\Core\Exceptions\ContainerException;

final class Database
{
    private ?PDO $pdo = null;
    private ?Capsule $capsule = null;

    public function __construct(private Config $config)
    {
    }

    public function pdo(): PDO
    {
        if ($this->pdo) {
            return $this->pdo;
        }

        $driver = (string) $this->config->get('database.driver', 'mysql');

        if ($driver === 'sqlite') {
            $path = (string) $this->config->get('database.database', BASE_PATH . '/storage/database.sqlite');
            $dsn = 'sqlite:' . $path;
            $this->pdo = new PDO($dsn);
        } elseif (in_array($driver, ['pgsql', 'postgres', 'postgresql'], true)) {
            $host = (string) $this->config->get('database.host', '127.0.0.1');
            $port = (string) $this->config->get('database.port', '5432');
            $db = (string) $this->config->get('database.database', 'walu');
            $user = (string) $this->config->get('database.username', 'postgres');
            $pass = (string) $this->config->get('database.password', '');
            $charset = (string) $this->config->get('database.charset', 'UTF8');

            $dsn = "pgsql:host={$host};port={$port};dbname={$db};options='--client_encoding={$charset}'";
            $this->pdo = new PDO($dsn, $user, $pass);
        } else {
            $host = (string) $this->config->get('database.host', '127.0.0.1');
            $port = (string) $this->config->get('database.port', '3306');
            $db = (string) $this->config->get('database.database', 'walu');
            $user = (string) $this->config->get('database.username', 'root');
            $pass = (string) $this->config->get('database.password', '');
            $charset = (string) $this->config->get('database.charset', 'utf8mb4');

            $dsn = "mysql:host={$host};port={$port};dbname={$db};charset={$charset}";
            $this->pdo = new PDO($dsn, $user, $pass);
        }

        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        return $this->pdo;
    }

    public function capsule(): Capsule
    {
        if ($this->capsule) {
            return $this->capsule;
        }

        if (! class_exists(Capsule::class)) {
            throw new ContainerException('Eloquent is not installed. Run composer require illuminate/database.');
        }

        $capsule = new Capsule();
        $capsule->addConnection($this->eloquentConfig(), 'default');
        $capsule->setAsGlobal();
        $capsule->bootEloquent();

        $this->capsule = $capsule;

        return $this->capsule;
    }

    public function eloquent(): DatabaseManager
    {
        return $this->capsule()->getDatabaseManager();
    }

    public function connection(?string $name = null): Connection
    {
        return $this->capsule()->getConnection($name);
    }

    private function eloquentConfig(): array
    {
        $driver = (string) $this->config->get('database.driver', 'mysql');
        $charset = (string) $this->config->get('database.charset', 'utf8mb4');
        $collation = (string) $this->config->get('database.collation', 'utf8mb4_unicode_ci');
        $prefix = (string) $this->config->get('database.prefix', '');

        $config = [
            'driver' => $driver,
            'host' => (string) $this->config->get('database.host', '127.0.0.1'),
            'port' => (string) $this->config->get('database.port', '3306'),
            'database' => (string) $this->config->get('database.database', 'walu'),
            'username' => (string) $this->config->get('database.username', 'root'),
            'password' => (string) $this->config->get('database.password', ''),
            'charset' => $charset,
            'collation' => $collation,
            'prefix' => $prefix,
            'prefix_indexes' => true,
            'strict' => (bool) $this->config->get('database.strict', true),
            'engine' => $this->config->get('database.engine', null),
            'options' => (array) $this->config->get('database.options', []),
        ];

        if ($driver === 'sqlite') {
            $config['database'] = (string) $this->config->get('database.database', BASE_PATH . '/storage/database.sqlite');
            $config['prefix'] = $prefix;
            $config['foreign_key_constraints'] = true;
        }

        if (in_array($driver, ['pgsql', 'postgres', 'postgresql'], true)) {
            $config['schema'] = $this->config->get('database.schema', 'public');
            $config['sslmode'] = $this->config->get('database.sslmode', 'prefer');
            $config['charset'] = $charset ?: 'UTF8';
            $config['collation'] = $collation ?: 'en_US.UTF-8';
        }

        return $config;
    }
}
