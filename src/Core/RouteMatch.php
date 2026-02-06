<?php

declare(strict_types=1);

namespace Walu\Core;

final class RouteMatch
{
    public function __construct(
        public mixed $handler,
        public array $middleware,
        public array $params
    ) {
    }
}
