// The signed-in user's blog posts, read and saved on the server. An entry has the shape of the
// post form (title, subtitle, excerpt, body, section, status, date, tags, metric) plus `id`,
// `cover` (an owner-only address, '' for none), `updatedAt` and `minutes`, the reading time,
// which is worked out here from the body.
import { defineStore } from 'pinia'
import { computed, ref } from 'vue'

import { errorInfo, http } from '@/lib/http'
import { useAuthStore } from '@/stores/auth'
import { textStats } from '@/utils/markdown'

const API = '/api/posts'
const TEXT_FIELDS = ['title', 'subtitle', 'excerpt', 'body', 'section', 'status', 'date', 'metric']

const withMinutes = (post) => ({ ...post, minutes: textStats(post.body).minutes || 1 })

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
  // `tags.1` belongs to its list.
  const fieldErrors = {}
  for (const [name, text] of Object.entries(error.fieldErrors)) {
    fieldErrors[name.split('.')[0]] ??= text
  }
  return { ok: false, status: error.status, error: message, fieldErrors }
}

export const usePostsStore = defineStore('posts', () => {
  const items = ref([])
  /** 'idle' before the first load, then 'loading', 'ready' or 'error'. */
  const status = ref('idle')
  /** The account the stored entries belong to. */
  const loadedFor = ref(null)

  /** Newest first, by post date. */
  const sorted = computed(() =>
    [...items.value].sort((a, b) => b.date.localeCompare(a.date) || b.id - a.id),
  )

  // Ids are numbers from the server but strings in an address, so they are compared as text.
  const byId = (id) => items.value.find((post) => String(post.id) === String(id))

  /** Never throws. What is already stored stays on screen while it refreshes. */
  async function load() {
    const userId = useAuthStore().user?.id ?? null
    if (loadedFor.value !== userId) items.value = []
    status.value = 'loading'
    try {
      const response = await http.get(API)
      items.value = response.data.map(withMinutes)
      loadedFor.value = userId
      status.value = 'ready'
    } catch {
      status.value = 'error'
    }
  }

  /**
   * Create (no id) or change. { ok: true, post } or { ok: false, error, fieldErrors }. Sent as
   * a multipart POST because of the cover file; PHP does not read files from a real PUT, so a
   * change says it is one with `_method`.
   */
  async function save(id, data, { coverFile = null, removeCover = false } = {}) {
    const body = new FormData()
    if (id) body.append('_method', 'PUT')
    for (const name of TEXT_FIELDS) body.append(name, data[name] ?? '')
    for (const tag of data.tags) body.append('tags[]', tag)
    if (coverFile) body.append('cover', coverFile)
    else if (removeCover) body.append('remove_cover', '1')

    try {
      const response = await http.post(id ? `${API}/${id}` : API, body)
      const saved = withMinutes(response.data)
      const at = items.value.findIndex((post) => post.id === saved.id)
      if (at === -1) items.value.push(saved)
      else items.value[at] = saved
      return { ok: true, post: saved }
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
    items.value = items.value.filter((post) => String(post.id) !== String(id))
    return { ok: true }
  }

  return { items, status, sorted, byId, load, save, remove }
})
