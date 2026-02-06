<?php

declare(strict_types=1);

namespace App\Middleware;

use Walu\Core\Middleware\MiddlewareInterface;
use Walu\Core\Middleware\RequestHandlerInterface;
use Walu\Core\Request;
use Walu\Core\Response;

final class PoweredBy implements MiddlewareInterface
{
    public function process(Request $request, RequestHandlerInterface $handler): Response
    {
        $response = $handler->handle($request);
        return $response->withHeader('X-Powered-By', 'Walu');
    }
}
