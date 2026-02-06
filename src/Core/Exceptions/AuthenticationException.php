<?php

declare(strict_types=1);

namespace Walu\Core\Exceptions;

final class AuthenticationException extends HttpException
{
    public function __construct(string $message = 'Unauthenticated')
    {
        parent::__construct($message, 401);
    }
}
