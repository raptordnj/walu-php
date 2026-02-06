<?php

declare(strict_types=1);

namespace Walu\Core\Error;

use ErrorException;
use Symfony\Component\ErrorHandler\ErrorHandler as SymfonyErrorHandler;

final class ErrorHandler
{
    public function register(): void
    {
        if (class_exists(SymfonyErrorHandler::class)) {
            SymfonyErrorHandler::register();
            return;
        }

        set_error_handler([$this, 'handleError']);
    }

    public function handleError(int $severity, string $message, string $file, int $line): bool
    {
        throw new ErrorException($message, 0, $severity, $file, $line);
    }
}
