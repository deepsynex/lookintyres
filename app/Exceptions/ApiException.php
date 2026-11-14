<?php

namespace App\Exceptions;

use Exception;

/**
 * Error with a stable machine code, rendered as
 * {"error":{"code":"…","message":"…","request_id":"…"}} (PLAN §6.3).
 */
class ApiException extends Exception
{
    public function __construct(
        public readonly string $errorCode,
        string $message,
        public readonly int $status = 400,
        public readonly array $details = [],
    ) {
        parent::__construct($message, $status);
    }

    public static function fieldNotAllowed(string $field): self
    {
        return new self('FIELD_NOT_ALLOWED', "Filtering or sorting on '$field' is not available for your account.", 422);
    }

    public static function invalidFilter(string $message): self
    {
        return new self('INVALID_FILTER', $message, 422);
    }
}
