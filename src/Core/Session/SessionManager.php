<?php

declare(strict_types=1);

namespace Walu\Core\Session;

use Symfony\Component\HttpFoundation\Session\Storage\Handler\MemcachedSessionHandler;
use Symfony\Component\HttpFoundation\Session\Storage\Handler\NativeFileSessionHandler;
use Symfony\Component\HttpFoundation\Session\Storage\Handler\NullSessionHandler;
use Symfony\Component\HttpFoundation\Session\Storage\Handler\PdoSessionHandler;
use Symfony\Component\HttpFoundation\Session\Storage\Handler\RedisSessionHandler;
use Walu\Core\Config;
use Walu\Core\Database;
use Walu\Core\Exceptions\ContainerException;

final class SessionManager
{
    private bool $configured = false;

    public function __construct(
        private Config $config,
        private Database $database
    ) {
    }

    public function start(): void
    {
        if (PHP_SAPI === 'cli') {
            return;
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $this->configure();
        session_start();
    }

    public function isStarted(): bool
    {
        return session_status() === PHP_SESSION_ACTIVE;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $this->start();
        return $_SESSION[$key] ?? $default;
    }

    public function put(string $key, mixed $value): void
    {
        $this->start();
        $_SESSION[$key] = $value;
    }

    public function has(string $key): bool
    {
        $this->start();
        return array_key_exists($key, $_SESSION);
    }

    public function forget(string $key): void
    {
        $this->start();
        unset($_SESSION[$key]);
    }

    public function all(): array
    {
        $this->start();
        return $_SESSION;
    }

    public function flush(): void
    {
        $this->start();
        $_SESSION = [];
        session_regenerate_id(true);
    }

    public function pull(string $key, mixed $default = null): mixed
    {
        $this->start();
        $value = $_SESSION[$key] ?? $default;
        unset($_SESSION[$key]);
        return $value;
    }

    public function flash(string $key, mixed $value): void
    {
        $this->start();
        $_SESSION['_flash'][$key] = $value;
    }

    public function getFlash(string $key, mixed $default = null): mixed
    {
        $this->start();
        $value = $_SESSION['_flash'][$key] ?? $default;
        unset($_SESSION['_flash'][$key]);
        return $value;
    }

    private function configure(): void
    {
        if ($this->configured) {
            return;
        }

        $driver = (string) $this->config->get('session.driver', 'file');
        $lifetime = (int) $this->config->get('session.lifetime', 120);
        $expireOnClose = (bool) $this->config->get('session.expire_on_close', false);

        $cookie = (string) $this->config->get('session.cookie', 'walu_session');
        if ($cookie !== '') {
            session_name($cookie);
        }

        $cookieParams = [
            'lifetime' => $expireOnClose ? 0 : $lifetime * 60,
            'path' => (string) $this->config->get('session.path', '/'),
            'domain' => (string) ($this->config->get('session.domain', '') ?? ''),
            'secure' => (bool) $this->config->get('session.secure', false),
            'httponly' => (bool) $this->config->get('session.http_only', true),
            'samesite' => (string) $this->config->get('session.same_site', 'lax'),
        ];

        session_set_cookie_params($cookieParams);
        ini_set('session.gc_maxlifetime', (string) ($lifetime * 60));
        ini_set('session.cookie_lifetime', (string) ($expireOnClose ? 0 : $lifetime * 60));

        $handler = $this->resolveHandler($driver, $lifetime);
        if ($handler !== null) {
            session_set_save_handler($handler, true);
        }

        $this->configured = true;
    }

    private function resolveHandler(string $driver, int $lifetime): ?\SessionHandlerInterface
    {
        return match ($driver) {
            'file' => $this->createFileHandler(),
            'database' => $this->createDatabaseHandler($lifetime),
            'redis' => $this->createRedisHandler($lifetime),
            'memcached', 'memcache' => $this->createMemcachedHandler($lifetime),
            'array', 'null' => new NullSessionHandler(),
            default => null,
        };
    }

    private function createFileHandler(): NativeFileSessionHandler
    {
        $path = (string) $this->config->get('session.files', BASE_PATH . '/storage/sessions');
        if (! is_dir($path)) {
            mkdir($path, 0775, true);
        }

        return new NativeFileSessionHandler($path);
    }

    private function createDatabaseHandler(int $lifetime): PdoSessionHandler
    {
        $options = [
            'db_table' => (string) $this->config->get('session.table', 'sessions'),
            'ttl' => $lifetime * 60,
        ];

        return new PdoSessionHandler($this->database->pdo(), $options);
    }

    private function createRedisHandler(int $lifetime): RedisSessionHandler
    {
        if (! class_exists(\Symfony\Component\Cache\Adapter\RedisAdapter::class)) {
            throw new ContainerException('Redis session driver requires symfony/cache.');
        }

        $redis = (array) $this->config->get('session.redis', []);
        $host = $redis['host'] ?? '127.0.0.1';
        $port = $redis['port'] ?? 6379;
        $db = $redis['database'] ?? 0;
        $password = $redis['password'] ?? null;
        $scheme = $redis['scheme'] ?? 'redis';
        $timeout = $redis['timeout'] ?? 1.5;
        $auth = $password ? ':' . $password . '@' : '';
        $dsn = sprintf('%s://%s%s:%s/%s', $scheme, $auth, $host, $port, $db);

        $client = \Symfony\Component\Cache\Adapter\RedisAdapter::createConnection($dsn, [
            'timeout' => (float) $timeout,
        ]);

        $prefix = (string) $this->config->get('session.prefix', 'walu_session:');

        return new RedisSessionHandler($client, [
            'prefix' => $prefix,
            'ttl' => $lifetime * 60,
        ]);
    }

    private function createMemcachedHandler(int $lifetime): MemcachedSessionHandler
    {
        if (! class_exists(\Memcached::class)) {
            throw new ContainerException('Memcached extension is not loaded.');
        }

        $memcachedConfig = (array) $this->config->get('session.memcached', []);
        $persistentId = $memcachedConfig['persistent_id'] ?? null;
        $client = new \Memcached($persistentId ?: null);

        if ($client->getServerList() === []) {
            $host = $memcachedConfig['host'] ?? '127.0.0.1';
            $port = $memcachedConfig['port'] ?? 11211;
            $client->addServer($host, (int) $port);
        }

        $options = $memcachedConfig['options'] ?? [];
        if (is_array($options)) {
            foreach ($options as $option => $value) {
                $client->setOption($option, $value);
            }
        }

        $prefix = (string) $this->config->get('session.prefix', 'walu_session:');

        return new MemcachedSessionHandler($client, [
            'prefix' => $prefix,
            'ttl' => $lifetime * 60,
        ]);
    }
}
