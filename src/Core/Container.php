<?php

declare(strict_types=1);

namespace Walu\Core;

use ArrayAccess;
use Closure;
use ReflectionClass;
use ReflectionFunction;
use ReflectionMethod;
use ReflectionNamedType;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Walu\Bridge\Laravel\Contracts\Container\Container as LaravelContainer;
use Walu\Core\Exceptions\ContainerException;

class Container extends ContainerBuilder implements ArrayAccess, LaravelContainer
{
    /** @var array<string, array<int, string>> */
    private array $tags = [];

    /** @var array<string, bool> */
    private array $resolved = [];

    /** @var array<string, array{factory: callable, shared: bool}> */
    private array $factoryBindings = [];

    /** @var array<string, object> */
    private array $factoryInstances = [];

    public function bind(string $abstract, callable|string|null $concrete = null, bool $shared = false): void
    {
        if (is_callable($concrete) && ! is_string($concrete)) {
            $this->factoryBindings[$abstract] = ['factory' => $concrete, 'shared' => $shared];
            unset($this->factoryInstances[$abstract]);
            if ($this->hasDefinition($abstract)) {
                $this->removeDefinition($abstract);
            }
            return;
        }

        $definition = $this->createDefinition($abstract, $concrete, $shared);
        $this->setDefinition($abstract, $definition);
    }

    public function bindIf(string $abstract, callable|string|null $concrete = null, bool $shared = false): void
    {
        if (! $this->bound($abstract)) {
            $this->bind($abstract, $concrete, $shared);
        }
    }

    public function singleton(string $abstract, callable|string|null $concrete = null): void
    {
        $this->bind($abstract, $concrete, true);
    }

    public function singletonIf(string $abstract, callable|string|null $concrete = null): void
    {
        if (! $this->bound($abstract)) {
            $this->singleton($abstract, $concrete);
        }
    }

    public function instance(string $abstract, object $instance): void
    {
        $this->set($abstract, $instance);
    }

    public function make(string $abstract, array $parameters = []): object
    {
        $abstract = $this->resolveAlias($abstract);

        if (isset($this->factoryBindings[$abstract])) {
            $binding = $this->factoryBindings[$abstract];
            if ($binding['shared'] && isset($this->factoryInstances[$abstract])) {
                return $this->factoryInstances[$abstract];
            }

            $factory = $binding['factory'];
            $args = [];
            if (is_array($factory)) {
                $reflection = new ReflectionMethod($factory[0], $factory[1]);
            } else {
                $reflection = new ReflectionFunction($factory);
            }
            $count = $reflection->getNumberOfParameters();
            if ($count >= 1) {
                $args[] = $this;
            }
            if ($count >= 2) {
                $args[] = $parameters;
            }

            $instance = $factory(...$args);
            if (! is_object($instance)) {
                throw new ContainerException("Factory for {$abstract} did not return an object.");
            }

            if ($binding['shared']) {
                $this->factoryInstances[$abstract] = $instance;
            }

            return $instance;
        }

        if (! $this->isCompiled() && $this->hasDefinition($abstract)) {
            $definition = $this->getDefinition($abstract);
            if (! $this->initialized($abstract)
                && $definition->isAutowired()
                && $definition->getArguments() === []
                && $definition->getFactory() === null
            ) {
                $class = $definition->getClass() ?? $abstract;
                $instance = $this->build($class);
                if ($definition->isShared()) {
                    $this->set($abstract, $instance);
                }
                $this->resolved[$abstract] = true;
                return $instance;
            }
        }

        if ($this->has($abstract)) {
            $this->resolved[$abstract] = true;
            return $this->get($abstract);
        }

        if (! class_exists($abstract)) {
            throw new ContainerException("Class {$abstract} does not exist.");
        }

        if ($parameters !== []) {
            $instance = $this->buildWithParameters($abstract, $parameters);
            $this->resolved[$abstract] = true;
            return $instance;
        }

        if (! $this->isCompiled()) {
            $instance = $this->build($abstract);
            $this->resolved[$abstract] = true;
            return $instance;
        }

        $instance = $this->build($abstract);
        $this->resolved[$abstract] = true;

        return $instance;
    }

    public function bound(string $abstract): bool
    {
        $abstract = $this->resolveAlias($abstract);

        return $this->has($abstract)
            || $this->hasDefinition($abstract)
            || $this->hasAlias($abstract)
            || array_key_exists($abstract, $this->factoryBindings);
    }

    public function alias(string $abstract, string $alias): void
    {
        $this->setAlias($alias, $abstract)->setPublic(true);
    }

    public function tag(string|array $abstracts, string|array $tags): void
    {
        $abstracts = (array) $abstracts;
        $tags = (array) $tags;

        foreach ($tags as $tag) {
            foreach ($abstracts as $abstract) {
                $this->tags[$tag][] = $abstract;
            }
            $this->tags[$tag] = array_values(array_unique($this->tags[$tag] ?? []));
        }
    }

    public function tagged(string $tag): array
    {
        $items = $this->tags[$tag] ?? [];
        $resolved = [];

        foreach ($items as $abstract) {
            $resolved[] = $this->make($abstract);
        }

        return $resolved;
    }

    public function factory(string $abstract): callable
    {
        return fn () => $this->make($abstract);
    }

    public function resolved(string $abstract): bool
    {
        $abstract = $this->resolveAlias($abstract);

        return $this->resolved[$abstract] ?? false;
    }

    public function flush(): void
    {
        $this->tags = [];
        $this->resolved = [];
        $this->factoryBindings = [];
        $this->factoryInstances = [];
        $this->setAliases([]);
    }

    public function call(callable|string $callback, array $parameters = [], ?string $defaultMethod = null): mixed
    {
        if (is_string($callback)) {
            if (str_contains($callback, '@')) {
                [$class, $method] = explode('@', $callback, 2);
                $callback = [$this->make($class), $method];
            } elseif (class_exists($callback)) {
                $callback = [$this->make($callback), $defaultMethod ?? '__invoke'];
            }
        }

        if (is_array($callback)) {
            $reflection = new ReflectionMethod($callback[0], $callback[1]);
            if (is_string($callback[0]) && ! $reflection->isStatic()) {
                $callback[0] = $this->make($callback[0]);
            }
        } else {
            $reflection = new ReflectionFunction($callback);
        }

        $arguments = [];
        foreach ($reflection->getParameters() as $parameter) {
            $name = $parameter->getName();

            if (array_key_exists($name, $parameters)) {
                $arguments[] = $parameters[$name];
                continue;
            }

            $type = $parameter->getType();
            if ($type instanceof ReflectionNamedType && ! $type->isBuiltin()) {
                $arguments[] = $this->make($type->getName());
                continue;
            }

            if ($parameter->isDefaultValueAvailable()) {
                $arguments[] = $parameter->getDefaultValue();
                continue;
            }

            $arguments[] = null;
        }

        if ($reflection instanceof ReflectionMethod) {
            $target = is_object($callback[0]) ? $callback[0] : null;
            return $reflection->invokeArgs($target, $arguments);
        }

        return $reflection->invokeArgs($arguments);
    }

    private function createDefinition(string $abstract, string|null $concrete, bool $shared): Definition
    {
        $definition = new Definition($concrete ?? $abstract);

        $definition->setAutowired(true);
        $definition->setAutoconfigured(true);
        $definition->setPublic(true);
        $definition->setShared($shared);

        return $definition;
    }

    private function buildWithParameters(string $concrete, array $parameters): object
    {
        $reflection = new ReflectionClass($concrete);

        if (! $reflection->isInstantiable()) {
            throw new ContainerException("Class {$concrete} is not instantiable.");
        }

        $constructor = $reflection->getConstructor();
        if ($constructor === null) {
            return $reflection->newInstance();
        }

        $arguments = [];
        foreach ($constructor->getParameters() as $parameter) {
            $name = $parameter->getName();
            if (array_key_exists($name, $parameters)) {
                $arguments[] = $parameters[$name];
                continue;
            }

            $type = $parameter->getType();
            if ($type instanceof ReflectionNamedType && ! $type->isBuiltin()) {
                $arguments[] = $this->make($type->getName());
                continue;
            }

            if ($parameter->isDefaultValueAvailable()) {
                $arguments[] = $parameter->getDefaultValue();
                continue;
            }

            $arguments[] = null;
        }

        return $reflection->newInstanceArgs($arguments);
    }

    private function build(string $concrete): object
    {
        $reflection = new ReflectionClass($concrete);

        if (! $reflection->isInstantiable()) {
            throw new ContainerException("Class {$concrete} is not instantiable.");
        }

        $constructor = $reflection->getConstructor();
        if ($constructor === null) {
            return $reflection->newInstance();
        }

        $arguments = [];
        foreach ($constructor->getParameters() as $parameter) {
            $type = $parameter->getType();

            if ($type instanceof ReflectionNamedType && ! $type->isBuiltin()) {
                $arguments[] = $this->make($type->getName());
                continue;
            }

            if ($parameter->isDefaultValueAvailable()) {
                $arguments[] = $parameter->getDefaultValue();
                continue;
            }

            $arguments[] = null;
        }

        return $reflection->newInstanceArgs($arguments);
    }

    private function resolveAlias(string $abstract): string
    {
        if ($this->hasAlias($abstract)) {
            return (string) $this->getAlias($abstract);
        }

        return $abstract;
    }

    public function offsetExists(mixed $offset): bool
    {
        return $this->bound((string) $offset);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return $this->make((string) $offset);
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        if (! is_string($offset)) {
            return;
        }

        if (is_object($value)) {
            $this->instance($offset, $value);
            return;
        }

        if ((is_callable($value) && ! is_string($value)) || is_string($value)) {
            $this->bind($offset, $value);
        }
    }

    public function offsetUnset(mixed $offset): void
    {
        if (! is_string($offset)) {
            return;
        }

        if ($this->has($offset)) {
            $this->set($offset, null);
        }

        if ($this->hasDefinition($offset)) {
            $this->removeDefinition($offset);
        }

        if ($this->hasAlias($offset)) {
            $this->removeAlias($offset);
        }

        if (isset($this->factoryBindings[$offset])) {
            unset($this->factoryBindings[$offset], $this->factoryInstances[$offset]);
        }
    }
}
