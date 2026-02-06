<?php

declare(strict_types=1);

namespace Walu\Core\Middleware;

use Walu\Core\Request;
use Walu\Core\Response;

interface MiddlewareInterface
{
    public function process(Request $request, RequestHandlerInterface $handler): Response;
}
