<?php

declare(strict_types=1);

namespace Walu\Core\Middleware;

use Walu\Core\Dispatcher;
use Walu\Core\Request;
use Walu\Core\Response;
use Walu\Core\RouteMatch;

final class ControllerHandler implements RequestHandlerInterface
{
    public function __construct(
        private Dispatcher $dispatcher,
        private RouteMatch $match
    ) {
    }

    public function handle(Request $request): Response
    {
        return $this->dispatcher->dispatch($this->match, $request);
    }
}
