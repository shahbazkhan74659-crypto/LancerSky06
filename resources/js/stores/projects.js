// The owner's coding and web projects, read and saved on the server. A project has the shape of
// the project form (title, summary, body, type, status, tags, started, ended, liveUrl,
// sourceUrl, featured) plus `id`, `cover` (an owner-only address, '' for none), `likes`, `liked`,
// `comments` (a count) and `updatedAt`. Only one project is featured at a time.
import { defineStore } from 'pinia'
import { computed, ref } from 'vue'

import { errorInfo, http } from '@/lib/http'
import { useAuthStore } from '@/stores/auth'

const API = '/api/projects'
const TEXT_FIELDS = ['title', 'summary', 'body', 'type', 'status', 'started', 'ended', 'liveUrl', 'sourceUrl']

/** A failed call in one shape, and a fresh CSRF cookie when the old one expired. */
async function failed(failure) {
  const error = errorInfo(failure)
  if (error.status === 419) await http.get('/api/me').catch(() => {})
  const message =
    error.status === 0
      ? 'The server could not be reached.'
      : error.status === 419
        ? 'Your session was refreshed. Please try again.'
        : error.status === 404
          ? 'That project is no longer there.'
          : error.message || 'Something went wrong. Please try again.'
  // `tags.1` belongs to its list.
  const fieldErrors = {}
  for (const [name, text] of Object.entries(error.fieldErrors)) {
    fieldErrors[name.split('.')[0]] ??= text
  }
  return { ok: false, status: error.status, error: message, fieldErrors }
}

export const useProjectsStore = defineStore('projects', () => {
  const items = ref([])
  /** 'idle' before the first load, then 'loading', 'ready' or 'error'. */
  const status = ref('idle')
  /** The account the stored projects belong to. */
  const loadedFor = ref(null)

  const featured = computed(() => items.value.find((project) => project.featured))
  // Ids are numbers from the server but strings in an address, so they are compared as text.
  const byId = (id) => items.value.find((project) => String(project.id) === String(id))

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

  /** Put the server's version of a project in the list (first, if it is new). */
  function keep(saved) {
    const at = items.value.findIndex((project) => project.id === saved.id)
    if (at === -1) items.value.unshift(saved)
    else items.value[at] = saved
    // Featuring one project un-features the others.
    if (saved.featured) {
      for (const other of items.value) if (other.id !== saved.id) other.featured = false
    }
  }

  /**
   * Add (no id) or change. { ok: true, project } or { ok: false, error, fieldErrors }. Sent as a
   * multipart POST because of the screenshot; PHP does not read files from a real PUT, so a
   * change says it is one with `_method`.
   */
  async function save(id, data, { coverFile = null, removeCover = false } = {}) {
    const body = new FormData()
    if (id) body.append('_method', 'PUT')
    for (const name of TEXT_FIELDS) body.append(name, data[name] ?? '')
    body.append('featured', data.featured ? '1' : '0')
    for (const tag of data.tags) body.append('tags[]', tag)
    if (coverFile) body.append('cover', coverFile)
    else if (removeCover) body.append('remove_cover', '1')

    try {
      const response = await http.post(id ? `${API}/${id}` : API, body)
      keep(response.data)
      return { ok: true, project: response.data }
    } catch (failure) {
      return failed(failure)
    }
  }

  /** The server fills or clears the end date to match, so its answer replaces the project. */
  async function setStatus(id, value) {
    try {
      keep((await http.patch(`${API}/${id}/status`, { status: value })).data)
      return { ok: true }
    } catch (failure) {
      return failed(failure)
    }
  }

  /** Feature this project in place of any other, or unfeature it. */
  async function toggleFeatured(id) {
    try {
      keep((await http.put(`${API}/${id}/featured`, { featured: !byId(id)?.featured })).data)
      return { ok: true }
    } catch (failure) {
      return failed(failure)
    }
  }

  async function toggleLike(id) {
    const project = byId(id)
    if (!project) return { ok: false, error: 'That project is no longer there.' }
    try {
      const url = `${API}/${id}/likes`
      const { data } = project.liked ? await http.delete(url) : await http.post(url)
      Object.assign(project, { likes: data.likes, liked: data.liked })
      return { ok: true }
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
    items.value = items.value.filter((project) => String(project.id) !== String(id))
    return { ok: true }
  }

  return { items, status, featured, byId, load, save, setStatus, toggleFeatured, toggleLike, remove }
})
