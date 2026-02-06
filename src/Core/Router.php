<?php

declare(strict_types=1);

namespace Walu\Core;

use Symfony\Component\Routing\Matcher\UrlMatcher;
use Symfony\Component\Routing\Matcher\UrlMatcherInterface;
use Symfony\Component\Routing\RequestContext;
use Symfony\Component\Routing\Route as SymfonyRoute;
use Symfony\Component\Routing\RouteCollection;
use Symfony\Component\Routing\Exception\MethodNotAllowedException;
use Symfony\Component\Routing\Exception\ResourceNotFoundException;

final class Router
{
    public const DYNAMIC_CONTROLLER_ACTION = '@@dynamic';

    private RouteCollection $collection;
    private array $definitions = [];
    private bool $caseInsensitive = false;

    public function __construct()
    {
        $this->collection = new RouteCollection();
    }

    public function caseInsensitive(bool $enabled = true): void
    {
        $this->caseInsensitive = $enabled;
    }

    public function get(string $path, mixed $handler, array $middleware = []): void
    {
        $this->add(['GET'], $path, $handler, $middleware);
    }

    public function post(string $path, mixed $handler, array $middleware = []): void
    {
        $this->add(['POST'], $path, $handler, $middleware);
    }

    public function put(string $path, mixed $handler, array $middleware = []): void
    {
        $this->add(['PUT'], $path, $handler, $middleware);
    }

    public function patch(string $path, mixed $handler, array $middleware = []): void
    {
        $this->add(['PATCH'], $path, $handler, $middleware);
    }

    public function delete(string $path, mixed $handler, array $middleware = []): void
    {
        $this->add(['DELETE'], $path, $handler, $middleware);
    }

    public function any(string $path, mixed $handler, array $middleware = []): void
    {
        $this->add(['GET', 'POST', 'PUT', 'PATCH', 'DELETE'], $path, $handler, $middleware);
    }

    public function add(array $methods, string $path, mixed $handler, array $middleware = []): void
    {
        $rawPath = $path;
        if ($this->caseInsensitive) {
            $path = strtolower($path);
        }

        [$compiledPath, $requirements, $defaults] = $this->compilePath($path);

        $defaults['_handler'] = $handler;
        $defaults['_middleware'] = $middleware;

        $route = new SymfonyRoute($compiledPath, $defaults, $requirements);
        $route->setMethods($methods);
        $route->setOption('utf8', true);

        $name = 'route_' . count($this->definitions);
        $this->collection->add($name, $route);

        $this->definitions[] = [
            'methods' => $methods,
            'path' => $rawPath,
            'handler' => $handler,
            'middleware' => $middleware,
        ];
    }

    public function match(string $method, string $path): ?RouteMatch
    {
        if ($this->caseInsensitive) {
            $path = strtolower($path);
        }

        $context = new RequestContext('/');
        $context->setMethod($method);

        return $this->matchWithContext($context, $path);
    }

    public function matchRequest(Request $request): ?RouteMatch
    {
        $path = $request->path();
        if ($this->caseInsensitive) {
            $path = strtolower($path);
        }

        $context = new RequestContext('/');
        $context->fromRequest($request);
        $context->setMethod($request->method());

        return $this->matchWithContext($context, $path);
    }

    /**
     * @return array<int, array{methods: array, path: string, handler: mixed, middleware: array}>
     */
    public function routes(): array
    {
        return $this->definitions;
    }

    private function matcher(RequestContext $context): UrlMatcherInterface
    {
        return new UrlMatcher($this->collection, $context);
    }

    private function matchWithContext(RequestContext $context, string $path): ?RouteMatch
    {
        $matcher = $this->matcher($context);

        try {
            $params = $matcher->match($path);
        } catch (ResourceNotFoundException | MethodNotAllowedException) {
            return null;
        }

        $handler = $params['_handler'] ?? null;
        $middleware = $params['_middleware'] ?? [];

        unset($params['_handler'], $params['_middleware'], $params['_route']);

        return new RouteMatch($handler, $middleware, $params);
    }

    private function compilePath(string $path): array
    {
        $path = '/' . trim($path, '/');
        if ($path === '//') {
            $path = '/';
        }

        if ($path === '/') {
            return ['/', [], []];
        }

        $segments = explode('/', trim($path, '/'));
        $requirements = [];
        $defaults = [];
        $compiled = '';

        foreach ($segments as $segment) {
            if (preg_match('/^\{(.+)\}$/', $segment, $m)) {
                $inside = $m[1];
                $optional = false;

                if (str_ends_with($inside, '?')) {
                    $optional = true;
                    $inside = substr($inside, 0, -1);
                }

                $name = $inside;
                $pattern = null;

                if (str_contains($inside, ':')) {
                    [$name, $pattern] = explode(':', $inside, 2);
                }

                $compiled .= '/{' . $name . '}';

                if ($pattern) {
                    $requirements[$name] = $pattern;
                }

                if ($optional) {
                    $defaults[$name] = null;
                }

                continue;
            }

            $compiled .= '/' . $segment;
        }

        return [$compiled === '' ? '/' : $compiled, $requirements, $defaults];
    }
}
