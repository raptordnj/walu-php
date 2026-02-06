<?php

declare(strict_types=1);

namespace Walu\Core\Exceptions;

use RuntimeException;

class HttpException extends RuntimeException
{
    public function __construct(string $message = 'HTTP Error', int $code = 500, ?\Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
