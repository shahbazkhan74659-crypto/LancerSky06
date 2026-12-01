import { ref, watch } from 'vue'

export const STORAGE_PREFIX = 'lancersky:v1:'

const listeners = new Set()

/** Subscribe to storage write failures (quota full, storage blocked). */
export function onStorageError(listener) {
  listeners.add(listener)
  return () => listeners.delete(listener)
}

export function readStorage(key, fallback, isValid = () => true, area = 'localStorage') {
  try {
    const raw = window[area].getItem(STORAGE_PREFIX + key)
    if (raw !== null) {
      const parsed = JSON.parse(raw)
      if (isValid(parsed)) return parsed
    }
  } catch {
    /* corrupt or blocked storage: use the fallback */
  }
  return typeof fallback === 'function' ? fallback() : fallback
}

export function writeStorage(key, value, area = 'localStorage') {
  try {
    if (value === null || value === undefined) window[area].removeItem(STORAGE_PREFIX + key)
    else window[area].setItem(STORAGE_PREFIX + key, JSON.stringify(value))
    return true
  } catch (error) {
    listeners.forEach((listener) => listener(error))
    return false
  }
}

export function clearStorage() {
  for (const area of ['localStorage', 'sessionStorage']) {
    try {
      Object.keys(window[area])
        .filter((key) => key.startsWith(STORAGE_PREFIX))
        .forEach((key) => window[area].removeItem(key))
    } catch {
      /* storage blocked: nothing to clear */
    }
  }
}

/** A ref that survives reloads. Writes are synchronous so no change is lost on navigation. */
export function persistedRef(key, seed, isValid) {
  const state = ref(readStorage(key, seed, isValid))
  writeStorage(key, state.value)
  watch(state, (value) => writeStorage(key, value), { deep: true, flush: 'sync' })
  return state
}

export const isArray = Array.isArray
export const isObject = (value) => !!value && typeof value === 'object' && !Array.isArray(value)
