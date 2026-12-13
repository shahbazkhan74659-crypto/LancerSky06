<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\TransformsRequest;

/**
 * Removes NUL characters from everything a request sends, before anything reads it.
 * PostgreSQL text cannot hold one and silently drops all that follows it. Passwords are left
 * exactly as typed (User::PASSWORD_RULES refuses a NUL in a new one instead).
 */
class RemoveNulCharacters extends TransformsRequest
{
    private const UNTOUCHED = ['password', 'password_confirmation', 'current_password'];

    protected function transform($key, $value)
    {
        if (! is_string($value) || in_array($key, self::UNTOUCHED, true)) {
            return $value;
        }

        return str_replace("\0", '', $value);
    }
}
