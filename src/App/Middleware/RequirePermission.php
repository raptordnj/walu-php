<?php

declare(strict_types=1);

namespace App\Middleware;

use Walu\Core\Auth\Sentinel;
use Walu\Core\Exceptions\AuthorizationException;
use Walu\Core\Exceptions\AuthenticationException;
use Walu\Core\Middleware\MiddlewareInterface;
use Walu\Core\Middleware\ParametricMiddlewareInterface;
use Walu\Core\Middleware\RequestHandlerInterface;
use Walu\Core\Request;
use Walu\Core\Response;

final class RequirePermission implements MiddlewareInterface, ParametricMiddlewareInterface
{
    /** @var array<int, string> */
    private array $permissions = [];

    public function __construct(private Sentinel $sentinel)
    {
    }

    public function setParameters(array $parameters): void
    {
        $this->permissions = $parameters;
    }

    public function process(Request $request, RequestHandlerInterface $handler): Response
    {
        if (! $this->sentinel->check()) {
            if ($this->wantsJson($request)) {
                return Response::json(['message' => 'Unauthenticated.'], 401);
            }
            throw new AuthenticationException();
        }

        if ($this->permissions !== [] && ! $this->sentinel->hasPermission($this->permissions)) {
            if ($this->wantsJson($request)) {
                return Response::json(['message' => 'Forbidden.'], 403);
            }
            throw new AuthorizationException();
        }

        return $handler->handle($request);
    }

    private function wantsJson(Request $request): bool
    {
        $accept = (string) $request->header('Accept', '');
        if (str_contains($accept, 'application/json')) {
            return true;
        }

        return str_starts_with($request->path(), '/admin/api');
    }
}
