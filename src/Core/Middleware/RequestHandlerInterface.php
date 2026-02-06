<?php

declare(strict_types=1);

namespace Walu\Core\Middleware;

use Walu\Core\Request;
use Walu\Core\Response;

interface RequestHandlerInterface
{
    public function handle(Request $request): Response;
}
