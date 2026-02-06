<?php

declare(strict_types=1);

namespace Walu\Core;

use ReflectionMethod;
use ReflectionNamedType;
use Walu\Core\Exceptions\NotFoundException;
use Walu\Support\Str;

final class Dispatcher
{
    public function __construct(private Container $container)
    {
    }

    public function dispatch(RouteMatch $match, Request $request): Response
    {
        $handler = $match->handler;
        $params = $match->params;

        if ($handler === Router::DYNAMIC_CONTROLLER_ACTION) {
            return $this->dispatchDynamic($params);
        }

        if (is_string($handler) && str_contains($handler, '@')) {
            [$controller, $action] = explode('@', $handler, 2);
            return $this->dispatchTo($controller, $action, $params);
        }

        if (is_array($handler) && count($handler) === 2) {
            [$controller, $action] = $handler;
            return $this->dispatchTo($controller, $action, $params);
        }

        if (is_callable($handler)) {
            $result = $handler($params);
            return $result instanceof Response ? $result : Response::html((string) $result);
        }

        throw new NotFoundException('Route handler not found.');
    }

    private function dispatchDynamic(array $params): Response
    {
        $controllerParam = $params['controller'] ?? 'home';
        $actionParam = $params['action'] ?? 'index';

        $controllerClass = 'App\\Controllers\\' . Str::studly($controllerParam) . 'Controller';
        $actionMethod = Str::camel($actionParam);

        return $this->dispatchTo($controllerClass, $actionMethod, $params);
    }

    private function dispatchTo(string $controller, string $action, array $params): Response
    {
        if (! class_exists($controller)) {
            throw new NotFoundException("Controller {$controller} not found.");
        }

        $instance = $this->container->make($controller);

        if (! method_exists($instance, $action)) {
            throw new NotFoundException("Action {$action} not found on {$controller}.");
        }

        $method = new ReflectionMethod($instance, $action);
        $arguments = [];

        foreach ($method->getParameters() as $parameter) {
            $name = $parameter->getName();
            if (array_key_exists($name, $params)) {
                $arguments[] = $params[$name];
                continue;
            }

            $type = $parameter->getType();
            if ($type instanceof ReflectionNamedType && ! $type->isBuiltin()) {
                $arguments[] = $this->container->make($type->getName());
                continue;
            }

            if ($parameter->isDefaultValueAvailable()) {
                $arguments[] = $parameter->getDefaultValue();
                continue;
            }

            $arguments[] = null;
        }

        $result = $method->invokeArgs($instance, $arguments);

        return $result instanceof Response ? $result : Response::html((string) $result);
    }
}
