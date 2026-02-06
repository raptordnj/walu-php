<?php

declare(strict_types=1);

namespace App\Middleware;

use Walu\Core\Auth\AuthManager;
use Walu\Core\Middleware\MiddlewareInterface;
use Walu\Core\Middleware\RequestHandlerInterface;
use Walu\Core\Request;
use Walu\Core\Response;

final class RedirectIfAuthenticated implements MiddlewareInterface
{
    public function __construct(private AuthManager $auth)
    {
    }

    public function process(Request $request, RequestHandlerInterface $handler): Response
    {
        if ($this->auth->check()) {
            return Response::redirect('/');
        }

        return $handler->handle($request);
    }
}
