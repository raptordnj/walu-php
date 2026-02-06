<?php

declare(strict_types=1);

namespace Walu\Core\Middleware;

use Walu\Core\Container;
use Walu\Core\Request;
use Walu\Core\Response;

final class Pipeline implements RequestHandlerInterface
{
    private int $index = 0;

    /** @var string[] */
    private array $stack = [];

    public function __construct(
        private Container $container,
        private RequestHandlerInterface $defaultHandler,
        private array $middlewareMap
    ) {
    }

    public function handle(Request $request): Response
    {
        if ($this->index >= count($this->stack)) {
            return $this->defaultHandler->handle($request);
        }

        $name = $this->stack[$this->index++];
        $class = $this->middlewareMap[$name] ?? $name;

        $middleware = $this->container->make($class);

        return $middleware->process($request, $this);
    }

    /**
     * @param string[] $stack
     */
    public function with(array $stack): self
    {
        $clone = clone $this;
        $clone->stack = $stack;
        $clone->index = 0;
        return $clone;
    }
}
