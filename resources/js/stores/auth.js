// The signed-in user and the progress of a password reset. The server decides
// everything; this store only calls the API and remembers what it answered.
import { defineStore } from 'pinia'
import { computed, ref } from 'vue'

import { LIMITS } from '@/data/constants'
import { errorInfo, http } from '@/lib/http'
import { isObject, readStorage, writeStorage } from '@/utils/storage'

const normaliseEmail = (value) => value.trim().toLowerCase()
const isReset = (value) => isObject(value) && typeof value.email === 'string'

/** The message a screen shows for a failed call (`error` is from errorInfo). */
export function errorText(error) {
  if (error.status === 0) return 'Cannot reach the server. Check your connection and try again.'
  if (error.status === 429) {
    const seconds = error.retryAfter > 0 ? error.retryAfter : 60
    return `Too many requests. Please try again in ${seconds} ${seconds === 1 ? 'second' : 'seconds'}.`
  }
  if (error.status === 419) return 'Your session expired. Please try again.'
  // These carry a message written for the visitor.
  if ([403, 422, 503].includes(error.status)) {
    return (
      Object.values(error.fieldErrors)[0] ??
      (error.message || 'Something went wrong. Please try again.')
    )
  }
  return 'Something went wrong. Please try again.'
}

export const useAuthStore = defineStore('auth', () => {
  /** The user from the server, or null. The session itself is an httpOnly cookie. */
  const user = ref(null)
  /** Password reset progress, kept for this tab only. Never a code or a password. */
  const reset = ref(readStorage('reset', null, isReset, 'sessionStorage'))

  const isSignedIn = computed(() => !!user.value)

  function saveReset(value) {
    reset.value = value
    writeStorage('reset', value, 'sessionStorage')
  }

  /** Never throws: { ok: true, data } or { ok: false, error }. */
  async function call(request) {
    try {
      const response = await request()
      return { ok: true, data: response.data }
    } catch (failure) {
      const error = errorInfo(failure)
      // The CSRF token expired. Any request hands out a fresh cookie, so fetch
      // one now and the next try will work.
      if (error.status === 419) await http.get('/api/me').catch(() => {})
      return { ok: false, error }
    }
  }

  /** Asks who is signed in. Only a 401 signs out; other failures change nothing. */
  async function checkSession() {
    const result = await call(() => http.get('/api/me'))
    if (result.ok) user.value = result.data
    else if (result.error.status === 401) user.value = null
  }

  async function signIn({ email, password, remember }) {
    const result = await call(() => http.post('/api/auth/login', { email, password, remember }))
    if (result.ok) {
      saveReset(null)
      user.value = result.data
    }
    return result
  }

  /** Stays signed in here if the server did not end the session. */
  async function signOut() {
    let result = await call(() => http.post('/api/auth/logout'))
    // A stale CSRF token: call() has just fetched a new one, so try once more.
    if (!result.ok && result.error.status === 419) {
      result = await call(() => http.post('/api/auth/logout'))
    }
    if (result.ok || result.error.status === 401) {
      saveReset(null)
      user.value = null
      return { ok: true }
    }
    return result
  }

  /** Step 1 of the reset flow, and "Resend code". */
  async function requestCode(email) {
    const address = normaliseEmail(email)
    const result = await call(() => http.post('/api/auth/password/forgot', { email: address }))
    const now = Date.now()

    if (result.ok) {
      saveReset({
        email: address,
        expiresAt: now + result.data.expires_in * 1000,
        resendAt: now + result.data.resend_after * 1000,
        verified: false,
      })
    } else if (result.error.cooldown) {
      // A code was sent less than a minute ago and is still the one to enter.
      const wait = result.error.retryAfter
      const age = LIMITS.resendSeconds - wait
      const known = reset.value?.email === address ? reset.value.expiresAt : null
      saveReset({
        email: address,
        expiresAt: known ?? now + (LIMITS.otpMinutes * 60 - age) * 1000,
        resendAt: now + wait * 1000,
        verified: false,
      })
    }
    return result
  }

  /** Step 2. A good code does not sign in; it unlocks the next two choices. */
  async function verifyCode(code) {
    const result = await call(() =>
      http.post('/api/auth/password/verify', { email: reset.value?.email, code }),
    )
    if (result.ok) saveReset({ ...reset.value, verified: true })
    return result
  }

  /** "Go to Home" after verifying: sign in without changing the password. */
  async function continueSession() {
    const result = await call(() => http.post('/api/auth/password/continue'))
    if (result.ok) {
      saveReset(null)
      user.value = result.data
    } else if (result.error.status === 403) {
      saveReset(null) // the verification has expired
    }
    return result
  }

  /** Step 3. The server ends every session; the user signs in again. */
  async function changePassword(password, confirmation) {
    const result = await call(() =>
      http.post('/api/auth/password/reset', { password, password_confirmation: confirmation }),
    )
    if (result.ok) {
      saveReset(null)
      user.value = null
    } else if (result.error.status === 403) {
      saveReset(null)
    }
    return result
  }

  return {
    user,
    reset,
    isSignedIn,
    checkSession,
    signIn,
    signOut,
    requestCode,
    verifyCode,
    continueSession,
    changePassword,
  }
})
