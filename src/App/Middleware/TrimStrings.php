<?php

declare(strict_types=1);

namespace App\Middleware;

use Walu\Core\Middleware\MiddlewareInterface;
use Walu\Core\Middleware\RequestHandlerInterface;
use Walu\Core\Request;
use Walu\Core\Response;

final class TrimStrings implements MiddlewareInterface
{
    public function process(Request $request, RequestHandlerInterface $handler): Response
    {
        $query = $this->trimArray($request->query());
        $post = $this->trimArray($request->post());

        $request = $request->withQuery($query)->withPost($post);

        return $handler->handle($request);
    }

    private function trimArray(array $data): array
    {
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $data[$key] = $this->trimArray($value);
            } elseif (is_string($value)) {
                $data[$key] = trim($value);
            }
        }

        return $data;
    }
}
