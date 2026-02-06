<?php

declare(strict_types=1);

namespace Walu\Core\Auth;

use Illuminate\Contracts\Auth\Access\Gate as GateContract;
use Walu\Bridge\Laravel\Auth\Access\Response as GateResponse;
use Walu\Core\Exceptions\AuthorizationException;

final class Gate implements GateContract
{
    /** @var array<string, callable> */
    private array $abilities = [];

    /** @var array<string, string> */
    private array $policies = [];

    /** @var array<int, callable> */
    private array $beforeCallbacks = [];

    /** @var array<int, callable> */
    private array $afterCallbacks = [];

    public function __construct(private AuthManager $auth, private Sentinel $sentinel)
    {
    }

    public function has($ability): bool
    {
        return isset($this->abilities[(string) $ability]);
    }

    public function define($ability, $callback): self
    {
        $this->abilities[(string) $ability] = $callback;
        return $this;
    }

    public function resource($name, $class, ?array $abilities = null): self
    {
        $map = $abilities ?? ['view', 'create', 'update', 'delete'];
        foreach ($map as $ability) {
            $this->define($name . '.' . $ability, $class . '@' . $ability);
        }
        return $this;
    }

    public function policy($class, $policy): self
    {
        $this->policies[(string) $class] = (string) $policy;
        return $this;
    }

    public function before(callable $callback): self
    {
        $this->beforeCallbacks[] = $callback;
        return $this;
    }

    public function after(callable $callback): self
    {
        $this->afterCallbacks[] = $callback;
        return $this;
    }

    public function allows($ability, $arguments = []): bool
    {
        return $this->check($ability, $arguments);
    }

    public function denies($ability, $arguments = []): bool
    {
        return ! $this->check($ability, $arguments);
    }

    public function check($abilities, $arguments = []): bool
    {
        foreach ((array) $abilities as $ability) {
            if (! $this->raw($ability, $arguments)) {
                return false;
            }
        }
        return true;
    }

    public function any($abilities, $arguments = []): bool
    {
        foreach ((array) $abilities as $ability) {
            if ($this->raw($ability, $arguments)) {
                return true;
            }
        }
        return false;
    }

    public function authorize($ability, $arguments = []): GateResponse
    {
        $response = $this->inspect($ability, $arguments);
        if ($response->denied()) {
            throw new AuthorizationException($response->message ?? 'This action is unauthorized.', 403);
        }
        return $response;
    }

    public function inspect($ability, $arguments = []): GateResponse
    {
        return $this->raw($ability, $arguments) ? GateResponse::allow() : GateResponse::deny();
    }

    public function raw($ability, $arguments = []): bool
    {
        $ability = (string) $ability;

        foreach ($this->beforeCallbacks as $callback) {
            $result = $callback($this->auth->user(), $ability, $arguments);
            if ($result !== null) {
                return (bool) $result;
            }
        }

        if (isset($this->abilities[$ability])) {
            $callback = $this->abilities[$ability];
            $result = $this->callAbility($callback, $arguments);
        } else {
            $result = $this->sentinel->hasPermission($ability);
        }

        foreach ($this->afterCallbacks as $callback) {
            $callback($this->auth->user(), $ability, $result, $arguments);
        }

        return (bool) $result;
    }

    public function getPolicyFor($class): mixed
    {
        $class = is_object($class) ? $class::class : (string) $class;
        return $this->policies[$class] ?? null;
    }

    public function forUser($user): self
    {
        return $this;
    }

    public function abilities(): array
    {
        return $this->abilities;
    }

    private function callAbility(mixed $callback, array $arguments): mixed
    {
        if (is_string($callback) && str_contains($callback, '@')) {
            [$class, $method] = explode('@', $callback, 2);
            $instance = app($class);
            return $instance->{$method}(...$arguments);
        }

        if (is_callable($callback)) {
            return $callback(...$arguments);
        }

        return null;
    }
}
