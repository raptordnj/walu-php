<?php

declare(strict_types=1);

namespace Walu\Core;

use ArrayAccess;
use Throwable;
use Walu\Bridge\Laravel\Contracts\Foundation\Application as LaravelApplication;
use Walu\Core\Error\ExceptionHandler;
use Walu\Core\Exceptions\NotFoundException;
use Walu\Core\Middleware\ControllerHandler;
use Walu\Core\Middleware\Pipeline;
use Walu\Core\Cache\CacheManager;
use Walu\Core\Session\SessionManager;

final class App implements ArrayAccess, LaravelApplication
{
    private static ?self $instance = null;

    public function __construct(
        private Container $container,
        private Router $router,
        private Config $config,
        private ExceptionHandler $exceptionHandler
    ) {
        self::$instance = $this;
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            throw new \RuntimeException('App instance not set.');
        }

        return self::$instance;
    }

    public function container(): Container
    {
        return $this->container;
    }

    public function bound(string $abstract): bool
    {
        return $this->container->bound($abstract);
    }

    public function get(string $id): mixed
    {
        return $this->container->get($id);
    }

    public function has(string $id): bool
    {
        return $this->container->has($id);
    }

    public function bind(string $abstract, callable|string|null $concrete = null, bool $shared = false): void
    {
        $this->container->bind($abstract, $concrete, $shared);
    }

    public function bindIf(string $abstract, callable|string|null $concrete = null, bool $shared = false): void
    {
        $this->container->bindIf($abstract, $concrete, $shared);
    }

    public function singleton(string $abstract, callable|string|null $concrete = null): void
    {
        $this->container->singleton($abstract, $concrete);
    }

    public function singletonIf(string $abstract, callable|string|null $concrete = null): void
    {
        $this->container->singletonIf($abstract, $concrete);
    }

    public function instance(string $abstract, object $instance): void
    {
        $this->container->instance($abstract, $instance);
    }

    public function make(string $abstract, array $parameters = []): object
    {
        return $this->container->make($abstract, $parameters);
    }

    public function call(callable|string $callback, array $parameters = [], ?string $defaultMethod = null): mixed
    {
        return $this->container->call($callback, $parameters, $defaultMethod);
    }

    public function alias(string $abstract, string $alias): void
    {
        $this->container->alias($abstract, $alias);
    }

    public function tag(string|array $abstracts, string|array $tags): void
    {
        $this->container->tag($abstracts, $tags);
    }

    public function tagged(string $tag): array
    {
        return $this->container->tagged($tag);
    }

    public function factory(string $abstract): callable
    {
        return $this->container->factory($abstract);
    }

    public function resolved(string $abstract): bool
    {
        return $this->container->resolved($abstract);
    }

    public function flush(): void
    {
        $this->container->flush();
    }

    public function version(): string
    {
        return '1.0.0';
    }

    public function basePath(string $path = ''): string
    {
        return rtrim(BASE_PATH . ($path !== '' ? '/' . ltrim($path, '/') : ''), '/');
    }

    public function appPath(string $path = ''): string
    {
        return $this->basePath('src/App' . ($path !== '' ? '/' . ltrim($path, '/') : ''));
    }

    public function configPath(string $path = ''): string
    {
        return $this->basePath('config' . ($path !== '' ? '/' . ltrim($path, '/') : ''));
    }

    public function storagePath(string $path = ''): string
    {
        return $this->basePath('storage' . ($path !== '' ? '/' . ltrim($path, '/') : ''));
    }

    public function resourcePath(string $path = ''): string
    {
        return $this->basePath('resources' . ($path !== '' ? '/' . ltrim($path, '/') : ''));
    }

    public function publicPath(string $path = ''): string
    {
        return $this->basePath('public' . ($path !== '' ? '/' . ltrim($path, '/') : ''));
    }

    public function databasePath(string $path = ''): string
    {
        return $this->basePath('database' . ($path !== '' ? '/' . ltrim($path, '/') : ''));
    }

    public function environment(string ...$environments): string|bool
    {
        $env = (string) $this->config->get('app.env', 'production');
        if ($environments === []) {
            return $env;
        }

        return in_array($env, $environments, true);
    }

    public function runningInConsole(): bool
    {
        return PHP_SAPI === 'cli';
    }

    public function isDownForMaintenance(): bool
    {
        return (bool) $this->config->get('app.maintenance', false);
    }

    public function offsetExists(mixed $offset): bool
    {
        return $this->container->offsetExists($offset);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return $this->container->offsetGet($offset);
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        $this->container->offsetSet($offset, $value);
    }

    public function offsetUnset(mixed $offset): void
    {
        $this->container->offsetUnset($offset);
    }

    public function view(): View
    {
        return $this->container->make(View::class);
    }

    public function cache(): CacheManager
    {
        return $this->container->make(CacheManager::class);
    }

    public function handle(Request $request): Response
    {
        $this->container->instance(Request::class, $request);
        $this->container->make(SessionManager::class)->start();
        $this->shareAuthUser();

        try {
            $match = $this->router->matchRequest($request);
            if (! $match) {
                throw new NotFoundException('No route matched.');
            }

            $dispatcher = new Dispatcher($this->container);
            $handler = new ControllerHandler($dispatcher, $match);

            $aliases = (array) $this->config->get('middleware.aliases', []);
            $global = (array) $this->config->get('middleware.global', []);
            $route = $match->middleware;
            $stack = array_values(array_unique(array_merge($global, $route)));

            $pipeline = new Pipeline($this->container, $handler, $aliases);

            $response = $pipeline->with($stack)->handle($request);
            $this->attachQueuedCookies($response);

            return $response;
        } catch (Throwable $e) {
            return $this->exceptionHandler->handle($e);
        }
    }

    private function shareAuthUser(): void
    {
        if (PHP_SAPI === 'cli') {
            return;
        }

        try {
            $auth = $this->container->make(\Walu\Core\Auth\AuthManager::class);
            $this->view()->share('auth_user', $auth->user());
        } catch (\Throwable) {
        }
    }

    private function attachQueuedCookies(Response $response): void
    {
        try {
            $jar = $this->container->make(\Walu\Core\Cookie\CookieJar::class);
        } catch (\Throwable) {
            return;
        }

        foreach ($jar->getQueuedCookies() as $cookie) {
            $response->headers->setCookie($cookie);
        }
    }
}
