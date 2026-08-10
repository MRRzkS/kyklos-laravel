<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Raised when Xendit answers with anything other than a success status.
 *
 * Xendit names the cause in an `error_code` field; that code is kept so the
 * interface can show the payer why the request failed instead of a generic
 * failure message.
 */
class XenditRequestException extends RuntimeException
{
    public function __construct(
        public readonly string $errorCode,
        public readonly int $httpStatus,
        string $message
    ) {
        parent::__construct($message);
    }
}
