import axios from 'axios';

// The one axios instance the whole app uses to talk to the Laravel API.
// - Same origin (Laravel serves the page), so the session cookie travels automatically.
// - For POST/PUT, axios reads the XSRF-TOKEN cookie Laravel sets and sends it back in the
//   X-XSRF-TOKEN header, which is what Laravel's CSRF check wants. No code needed for that.
// - `Accept: application/json` makes Laravel answer with JSON errors (never an HTML redirect).
export const http = axios.create({
    withCredentials: true,
    headers: { Accept: 'application/json' },
});

/**
 * Turns any failed request into one plain shape the screens can read:
 *   status      0 when the server could not be reached (network down, server stopped)
 *   message     the server's own message, if it sent one
 *   fieldErrors { fieldName: 'first message' } from a 422 answer
 *   retryAfter  seconds to wait (429), from the body or the Retry-After header
 *   cooldown    true when the 429 is the resend cooldown for a code
 */
export function errorInfo(error) {
    const response = error?.response;

    if (!response) {
        return { status: 0, message: '', fieldErrors: {}, retryAfter: null, cooldown: false };
    }

    const header = Number.parseInt(response.headers?.['retry-after'], 10);
    const retryAfter = response.data?.retry_after ?? (Number.isFinite(header) ? header : null);

    const fieldErrors = {};

    for (const [field, messages] of Object.entries(response.data?.errors ?? {})) {
        fieldErrors[field] = Array.isArray(messages) ? messages[0] : messages;
    }

    // true for the "a code was just sent" 429, not for a general rate limit
    const cooldown = response.data?.retry_after !== undefined;

    return { status: response.status, message: response.data?.message ?? '', fieldErrors, retryAfter, cooldown };
}
