<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Thrown when a new OTP is requested before the resend cooldown has passed.
 */
class OtpCooldownException extends RuntimeException
{
    public function __construct(public readonly int $retryAfter)
    {
        parent::__construct("Please wait {$retryAfter} seconds before requesting another code.");
    }
}
