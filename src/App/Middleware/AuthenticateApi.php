<?php

declare(strict_types=1);

namespace App\Middleware;

use Walu\Core\Auth\AuthManager;
use Walu\Core\Exceptions\AuthenticationException;
use Walu\Core\Middleware\MiddlewareInterface;
use Walu\Core\Middleware\RequestHandlerInterface;
use Walu\Core\Request;
use Walu\Core\Response;

final class AuthenticateApi implements MiddlewareInterface
{
    public function __construct(private AuthManager $auth)
    {
    }

    public function process(Request $request, RequestHandlerInterface $handler): Response
    {
        $token = $this->extractToken($request);
        if (! $token) {
            return Response::json(['message' => 'Unauthenticated.'], 401);
        }

        $result = $this->auth->userFromToken($token);
        if (! $result) {
            return Response::json(['message' => 'Unauthenticated.'], 401);
        }

        $this->auth->setUser($result['user'], $result['token']);

        return $handler->handle($request);
    }

    private function extractToken(Request $request): ?string
    {
        $headerName = (string) config('auth.guards.api.header', 'Authorization');
        $prefix = (string) config('auth.guards.api.prefix', 'Bearer ');
        $header = $request->header($headerName, '');

        if (is_string($header) && $header !== '' && str_starts_with($header, $prefix)) {
            return trim(substr($header, strlen($prefix)));
        }

        $token = $request->input('token');
        if (is_string($token) && $token !== '') {
            return $token;
        }

        return null;
    }
}
