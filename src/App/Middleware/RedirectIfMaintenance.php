<?php

declare(strict_types=1);

namespace App\Middleware;

use Walu\Core\Middleware\MiddlewareInterface;
use Walu\Core\Middleware\RequestHandlerInterface;
use Walu\Core\Request;
use Walu\Core\Response;

final class RedirectIfMaintenance implements MiddlewareInterface
{
    public function process(Request $request, RequestHandlerInterface $handler): Response
    {
        if (config('app.maintenance', false) && $request->path() !== '/maintenance') {
            return Response::redirect('/maintenance', 302);
        }

        return $handler->handle($request);
    }
}
