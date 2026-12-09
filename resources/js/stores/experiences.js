// The signed-in user's experiences, read and saved on the server. An entry here has the shape
// of the Add / Edit form, which is also what the server sends, plus `slug`, its address.
import { defineStore } from 'pinia'
import { computed, ref } from 'vue'

import { errorInfo, http } from '@/lib/http'
import { useAuthStore } from '@/stores/auth'
import { experienceSlug } from '@/utils/experienceAddress'

const API = '/api/experiences'

// Rows come from the server without ids; lists on the page need one per row.
let rowId = 0

function withRowIds(value) {
  if (Array.isArray(value)) {
    return value.map((item) =>
      item && typeof item === 'object' && !Array.isArray(item)
        ? { id: `r${++rowId}`, ...withRowIds(item) }
        : item,
    )
  }
  if (!value || typeof value !== 'object') return value
  return Object.fromEntries(Object.entries(value).map(([key, item]) => [key, withRowIds(item)]))
}

function fromServer(data) {
  const entry = { ...data, slug: experienceSlug(data) }
  const details = withRowIds(data[data.type] ?? {})
  // A gallery slot's picture sits beside its caption, as in the form.
  if (data.freelance?.gallery) {
    details.gallery = data.freelance.gallery.map((picture) => ({
      id: `g${picture.id}`,
      position: picture.position,
      caption: picture.caption,
      image: picture,
    }))
  }
  // The pictures keep their own ids.
  for (const key of ['certificate', 'screenshot']) {
    if (key in (data[data.type] ?? {})) details[key] = data[data.type][key]
  }
  entry[data.type] = details
  return entry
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
        : error.message || 'Something went wrong. Please try again.'
  return { ok: false, status: error.status, error: message, fieldErrors: error.fieldErrors }
}

export const useExperiencesStore = defineStore('experiences', () => {
  /** Newest start date first, as the server sends them. */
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
      items.value = response.data.map(fromServer)
      loadedFor.value = userId
      status.value = 'ready'
    } catch {
      status.value = 'error'
    }
  }

  /** The entries Profile shows, in the order the owner chose (place 1 first). */
  const shownOnProfile = computed(() =>
    items.value
      .filter((entry) => entry.profile_position)
      .sort((a, b) => a.profile_position - b.profile_position),
  )

  const find = (id) => items.value.find((entry) => entry.id === id)

  /** Create (no id) or update. { ok: true, id } or { ok: false, error, fieldErrors }. */
  async function save(id, body) {
    try {
      const response = id ? await http.put(`${API}/${id}`, body) : await http.post(API, body)
      return { ok: true, id: response.data.id }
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
    items.value = items.value.filter((entry) => entry.id !== id)
    return { ok: true }
  }

  /** Fill a picture slot. Without a file only the caption of the stored picture changes. */
  async function savePicture(id, { purpose, position, file, caption }) {
    const body = new FormData()
    body.append('purpose', purpose)
    body.append('position', position)
    if (file) body.append('image', file)
    if (caption !== undefined) body.append('caption', caption)
    try {
      await http.post(`${API}/${id}/images`, body)
      return { ok: true }
    } catch (failure) {
      return failed(failure)
    }
  }

  async function removePicture(id, pictureId) {
    try {
      await http.delete(`${API}/${id}/images/${pictureId}`)
      return { ok: true }
    } catch (failure) {
      return failed(failure)
    }
  }

  return { items, status, shownOnProfile, load, find, save, remove, savePicture, removePicture }
})
