<?php

namespace App\Http\Requests\Concerns;

/**
 * Trims and lowercases the email before validation, so " A@Example.com "
 * and "a@example.com" are the same account.
 */
trait NormalizesEmail
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->email)) {
            $this->merge(['email' => strtolower(trim($this->email))]);
        }
    }
}
