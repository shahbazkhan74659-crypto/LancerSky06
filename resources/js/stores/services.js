// The signed-in user's service propositions, read and saved on the server. An entry here has the
// shape of the Services form (title, summary, tags, description, points, solution, hook, pitch)
// plus `id` and `uses`, the number of times its pitch was copied. The server sends the list
// oldest first, which is the order the page shows.
import { defineStore } from 'pinia'
import { ref } from 'vue'

import { errorInfo, http } from '@/lib/http'
import { useAuthStore } from '@/stores/auth'

const API = '/api/services'

/** A failed call in one shape, and a fresh CSRF cookie when the old one expired. */
async function failed(failure) {
  const error = errorInfo(failure)
  if (error.status === 419) await http.get('/api/me').catch(() => {})
  const message =
    error.status === 0
      ? 'The server could not be reached.'
      : error.status === 419
        ? 'Your session was refreshed. Please try again.'
        : error.message || 'Something went wrong. Please try again.'
  // `tags.1` and `points.0` belong to their list.
  const fieldErrors = {}
  for (const [name, text] of Object.entries(error.fieldErrors)) {
    fieldErrors[name.split('.')[0]] ??= text
  }
  return { ok: false, status: error.status, error: message, fieldErrors }
}

export const useServicesStore = defineStore('services', () => {
  /** Oldest first, as the server sends them. */
  const items = ref([])
  /** 'idle' before the first load, then 'loading', 'ready' or 'error'. */
  const status = ref('idle')
  /** The account the stored entries belong to. */
  const loadedFor = ref(null)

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

  // Ids are numbers from the server but strings in an address, so they are compared as text.
  const byId = (id) => items.value.find((item) => String(item.id) === String(id))

  /** Position in the list, from 0; -1 when there is no such service. */
  const indexOf = (id) => items.value.findIndex((item) => String(item.id) === String(id))

  /** Create (no id) or change. { ok: true, id } or { ok: false, error, fieldErrors }. */
  async function save(id, data) {
    try {
      const response = id ? await http.put(`${API}/${id}`, data) : await http.post(API, data)
      const saved = response.data
      const at = indexOf(saved.id)
      if (at === -1) items.value.push(saved)
      else items.value[at] = saved
      return { ok: true, id: saved.id }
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
    items.value = items.value.filter((item) => String(item.id) !== String(id))
    return { ok: true }
  }

  /** One more time this pitch was copied; the count comes back from the server. */
  async function markUsed(id) {
    try {
      const response = await http.post(`${API}/${id}/use`)
      const item = byId(id)
      if (item) item.uses = response.data.uses
      return { ok: true }
    } catch (failure) {
      return failed(failure)
    }
  }

  return { items, status, load, byId, indexOf, save, remove, markUsed }
})
