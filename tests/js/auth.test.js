import { createPinia, setActivePinia } from 'pinia'
import { beforeEach, describe, expect, it, vi } from 'vitest'
import { createMemoryHistory } from 'vue-router'

import { resolveScreen, screen, setScreen, useAuthScreen } from '@/composables/useAuthScreen'
import { http } from '@/lib/http'
import { createAppRouter } from '@/router'
import { errorText, useAuthStore } from '@/stores/auth'

const ok = (data = {}) => Promise.resolve({ data })
const fail = (status, data = {}) => Promise.reject({ response: { status, data, headers: {} } })
const USER = { id: 1, email: 'a@example.com' }
const SENT = { expires_in: 600, resend_after: 60 }

beforeEach(() => {
  vi.restoreAllMocks()
  sessionStorage.clear()
  setActivePinia(createPinia())
  setScreen('sign-in')
  window.scrollTo = () => {}
})

describe('screen order', () => {
  it('opens reset screens only in order', () => {
    const requested = { email: 'a@example.com', verified: false }
    const verified = { ...requested, verified: true }
    expect(resolveScreen('verify-code', null)).toBe('forgot-password')
    expect(resolveScreen('new-password', null)).toBe('forgot-password')
    expect(resolveScreen('verified', requested)).toBe('verify-code')
    expect(resolveScreen('new-password', requested)).toBe('verify-code')
    expect(resolveScreen('verify-code', verified)).toBe('verified')
    expect(resolveScreen('new-password', verified)).toBe('new-password')
    expect(resolveScreen('nonsense', null)).toBe('sign-in')
  })

  it('remembers the screen for a refresh and sets the title', () => {
    useAuthScreen().go('forgot-password')
    expect(screen.value).toBe('forgot-password')
    expect(sessionStorage.getItem('lancersky:v1:screen')).toBe('"forgot-password"')
    expect(document.title).toBe('Forgot password · LancerSky')
  })
})

describe('router', () => {
  it('keeps guests on /login and signed-in users away from it', async () => {
    const router = createAppRouter(createMemoryHistory())
    const auth = useAuthStore()
    await router.push('/')
    expect(router.currentRoute.value.path).toBe('/login')
    await router.push('/anything/else')
    expect(router.currentRoute.value.path).toBe('/login')
    auth.user = USER
    await router.push('/')
    expect(router.currentRoute.value.path).toBe('/')
    await router.push('/login')
    expect(router.currentRoute.value.path).toBe('/')
  })
})

describe('auth store', () => {
  it('signs in only when the server accepts', async () => {
    const auth = useAuthStore()
    const post = vi
      .spyOn(http, 'post')
      .mockImplementationOnce(() => fail(422, { errors: { email: ['No match.'] } }))
      .mockImplementationOnce(() => ok(USER))
    const input = { email: 'a@example.com', password: 'x', remember: true }

    const refused = await auth.signIn(input)
    expect(errorText(refused.error)).toBe('No match.')
    expect(auth.isSignedIn).toBe(false)

    await auth.signIn(input)
    expect(auth.isSignedIn).toBe(true)
    expect(post).toHaveBeenLastCalledWith('/api/auth/login', input)
  })

  it('runs the reset flow and never stores a code or password', async () => {
    const auth = useAuthStore()
    const post = vi
      .spyOn(http, 'post')
      .mockImplementationOnce(() => ok(SENT))
      .mockImplementationOnce(() => ok())
      .mockImplementationOnce(() => ok())

    await auth.requestCode(' A@Example.com ')
    expect(auth.reset).toMatchObject({ email: 'a@example.com', verified: false })
    await auth.verifyCode('123456')
    expect(auth.reset.verified).toBe(true)
    expect(sessionStorage.getItem('lancersky:v1:reset')).not.toContain('123456')

    await auth.changePassword('a-new-password', 'a-new-password')
    expect(post).toHaveBeenLastCalledWith('/api/auth/password/reset', {
      password: 'a-new-password',
      password_confirmation: 'a-new-password',
    })
    expect(auth.reset).toBeNull()
  })

  it('treats the resend cooldown as a code already on its way', async () => {
    const auth = useAuthStore()
    vi.spyOn(http, 'post').mockImplementation(() => fail(429, { retry_after: 40 }))
    const before = Date.now()

    const result = await auth.requestCode('a@example.com')

    expect(result.error.cooldown).toBe(true)
    expect(auth.reset.resendAt - before).toBeGreaterThanOrEqual(40_000)
    // 20 seconds old, so 580 of its 600 seconds are left.
    expect(Math.round((auth.reset.expiresAt - before) / 1000)).toBe(580)
  })

  it('does not treat a general rate limit as a sent code', async () => {
    const auth = useAuthStore()
    vi.spyOn(http, 'post').mockImplementation(() => fail(429))
    await auth.requestCode('a@example.com')
    expect(auth.reset).toBeNull()
  })

  it('forgets the progress when the verification has expired', async () => {
    const auth = useAuthStore()
    vi.spyOn(http, 'post')
      .mockImplementationOnce(() => ok(SENT))
      .mockImplementationOnce(() => fail(403, { message: 'Expired.' }))
    await auth.requestCode('a@example.com')
    await auth.continueSession()
    expect(auth.reset).toBeNull()
    expect(auth.isSignedIn).toBe(false)
  })

  it('fetches a new CSRF cookie after a 419', async () => {
    const auth = useAuthStore()
    vi.spyOn(http, 'post').mockImplementation(() => fail(419))
    const get = vi.spyOn(http, 'get').mockImplementation(() => fail(401))
    const result = await auth.signIn({ email: 'a@example.com', password: 'x', remember: false })
    expect(get).toHaveBeenCalledWith('/api/me')
    expect(errorText(result.error)).toBe('Your session expired. Please try again.')
  })

  it('signs out only on a 401 session check', async () => {
    const auth = useAuthStore()
    auth.user = USER
    vi.spyOn(http, 'get')
      .mockImplementationOnce(() => fail(500))
      .mockImplementationOnce(() => fail(401))
    await auth.checkSession()
    expect(auth.isSignedIn).toBe(true)
    await auth.checkSession()
    expect(auth.isSignedIn).toBe(false)
  })

  it('stays signed in when the server cannot end the session', async () => {
    const auth = useAuthStore()
    auth.user = USER
    vi.spyOn(http, 'post').mockImplementation(() => Promise.reject(new Error('offline')))
    const result = await auth.signOut()
    expect(errorText(result.error)).toContain('Cannot reach the server')
    expect(auth.isSignedIn).toBe(true)
  })
})
