// The five sign-in screens share one address (/login), so the current screen is
// kept here instead of in the URL. It survives a refresh in this tab.
import { ref } from 'vue'

import { useAuthStore } from '@/stores/auth'
import { readStorage, writeStorage } from '@/utils/storage'

/** `reset`: the password-reset progress needed to open the screen. */
export const SCREENS = {
  'sign-in': { title: 'Sign in' },
  'forgot-password': { title: 'Forgot password' },
  'verify-code': { title: 'Check your email', reset: 'requested' },
  verified: { title: 'Verification successful', reset: 'verified' },
  'new-password': { title: 'Set a new password', reset: 'verified' },
}

const isScreen = (value) => typeof value === 'string' && Object.hasOwn(SCREENS, value)

/** The screen that may actually be shown: reset screens must be reached in order. */
export function resolveScreen(name, reset) {
  if (!isScreen(name)) return 'sign-in'
  const needs = SCREENS[name].reset
  if (needs && !reset) return 'forgot-password'
  if (needs === 'verified' && !reset.verified) return 'verify-code'
  if (name === 'verify-code' && reset.verified) return 'verified'
  return name
}

export const screen = ref(readStorage('screen', 'sign-in', isScreen, 'sessionStorage'))

export function setScreen(name) {
  screen.value = name
  writeStorage('screen', name, 'sessionStorage')
}

export function useAuthScreen() {
  const auth = useAuthStore()

  function go(name) {
    setScreen(resolveScreen(name, auth.reset))
    document.title = `${SCREENS[screen.value].title} · LancerSky`
    window.scrollTo(0, 0)
  }

  return { screen, go }
}
