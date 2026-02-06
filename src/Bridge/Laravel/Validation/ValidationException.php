<?php

declare(strict_types=1);

namespace Walu\Bridge\Laravel\Validation;

use Exception;
use Walu\Core\Validation\MessageBag;
use Walu\Core\Validation\Validator;

final class ValidationException extends Exception
{
    public function __construct(
        public readonly Validator $validator,
        string $message = 'The given data was invalid.',
        public readonly int $status = 422
    ) {
        parent::__construct($message, $status);
    }

    public function errors(): array
    {
        return $this->validator->errors()->getMessages();
    }

    public function getMessageBag(): MessageBag
    {
        return $this->validator->errors();
    }
}
