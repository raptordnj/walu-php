<?php

declare(strict_types=1);

namespace App\Middleware;

use Walu\Core\Auth\AuthManager;
use Walu\Core\Middleware\MiddlewareInterface;
use Walu\Core\Middleware\RequestHandlerInterface;
use Walu\Core\Request;
use Walu\Core\Response;

final class Authenticate implements MiddlewareInterface
{
    public function __construct(private AuthManager $auth)
    {
    }

    public function process(Request $request, RequestHandlerInterface $handler): Response
    {
        if ($this->auth->check()) {
            return $handler->handle($request);
        }

        $redirect = (string) config('auth.guards.web.redirect', '/login');
        return Response::redirect($redirect);
    }
}
