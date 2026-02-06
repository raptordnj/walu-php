<?php

declare(strict_types=1);

namespace Walu\Core\Middleware;

interface ParametricMiddlewareInterface
{
    /**
     * @param array<int, string> $parameters
     */
    public function setParameters(array $parameters): void;
}
