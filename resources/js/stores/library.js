// The signed-in user's Library works, read and saved on the server. A work has the server's
// shape: id, scope, type, title, tagline, date, image, video (owner-only addresses, one of them
// ''), fileName, fileSize, duration ('0:42' or '') and featuredPosition (1 to 3, or null).
import { defineStore } from 'pinia'
import { computed, ref } from 'vue'

import { errorInfo, http } from '@/lib/http'
import { useAuthStore } from '@/stores/auth'

export const FEATURED_MAX = 3

const API = '/api/works'
const TEXT_FIELDS = ['scope', 'type', 'title', 'tagline']

/** '1:18' as 78 seconds, the form the server takes. */
const toSeconds = (duration) => {
  const [minutes, seconds] = duration.split(':').map(Number)
  return minutes * 60 + seconds
}

/** A failed call in one shape, and a fresh CSRF cookie when the old one expired. */
async function failed(failure) {
  const error = errorInfo(failure)
  if (error.status === 419) await http.get('/api/me').catch(() => {})
  const message =
    error.status === 0
      ? 'The server could not be reached.'
      : error.status === 419
        ? 'Your session was refreshed. Please try again.'
        : error.status === 413
          ? 'The file is too large for the server.'
          : error.message || 'Something went wrong. Please try again.'
  const fieldErrors = error.status === 413 ? { file: message } : error.fieldErrors
  return { ok: false, status: error.status, error: message, fieldErrors }
}

export const useLibraryStore = defineStore('library', () => {
  const items = ref([])
  /** 'idle' before the first load, then 'loading', 'ready' or 'error'. */
  const status = ref('idle')
  /** The account the stored works belong to. */
  const loadedFor = ref(null)

  /** In the order they were marked. */
  const featured = computed(() =>
    items.value
      .filter((work) => work.featuredPosition)
      .sort((a, b) => a.featuredPosition - b.featuredPosition),
  )

  // Ids are numbers from the server but strings in an address, so they are compared as text.
  const byId = (id) => items.value.find((work) => String(work.id) === String(id))

  /** Never throws. What is already stored stays on screen while it refreshes. */
  async function load() {
    const userId = useAuthStore().user?.id ?? null
    if (loadedFor.value !== userId) items.value = []
    status.value = 'loading'
    try {
      const response = await http.get(API)
      items.value = response.data
      loadedFor.value = userId
      status.value = 'ready'
    } catch {
      status.value = 'error'
    }
  }

  /**
   * Add (no id) or change. `file` is only given when a new one was picked. Sent as a multipart
   * POST; PHP does not read files from a real PUT, so a change says it is one with `_method`.
   * { ok: true, work } or { ok: false, error, fieldErrors }.
   */
  async function save(id, data, { file = null, duration = '', onProgress } = {}) {
    const body = new FormData()
    if (id) body.append('_method', 'PUT')
    for (const name of TEXT_FIELDS) body.append(name, data[name])
    if (file) {
      body.append('file', file)
      if (duration) body.append('duration', toSeconds(duration))
    }

    try {
      const response = await http.post(id ? `${API}/${id}` : API, body, {
        onUploadProgress: (event) => onProgress?.(event.progress ?? 0),
      })
      const saved = response.data
      const at = items.value.findIndex((work) => work.id === saved.id)
      if (at === -1) items.value.unshift(saved)
      else items.value[at] = saved
      return { ok: true, work: saved }
    } catch (failure) {
      return failed(failure)
    }
  }

  async function remove(id) {
    try {
      await http.delete(`${API}/${id}`)
    } catch (failure) {
      // Already gone is as good as deleted.
      if (failure?.response?.status !== 404) return failed(failure)
    }
    items.value = items.value.filter((work) => work.id !== id)
    await load() // the featured places after it have moved up
    return { ok: true }
  }

  /** Mark or unmark. The server keeps the limit and the places, so the list is read again. */
  async function toggleFeatured(id) {
    try {
      await http.put(`${API}/${id}/featured`, { featured: !byId(id)?.featuredPosition })
    } catch (failure) {
      return failed(failure)
    }
    await load()
    return { ok: true }
  }

  return { items, status, featured, byId, load, save, remove, toggleFeatured }
})
