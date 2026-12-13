// The signed-in user's tasks for today, read and saved on the server. A task is { id, text,
// done }. The server deletes earlier days' tasks when the list is asked for and says how many
// there were; that is kept in `expired` until the message is closed.
import { defineStore } from 'pinia'
import { ref } from 'vue'

import { errorInfo, http } from '@/lib/http'
import { useAuthStore } from '@/stores/auth'

const API = '/api/daily-tasks'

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
          ? 'That task has expired or was removed.'
          : error.message || 'Something went wrong. Please try again.'
  return { ok: false, error: message }
}

export const useDailyTasksStore = defineStore('dailyTasks', () => {
  const items = ref([])
  /** 'idle' before the first load, then 'loading', 'ready' or 'error'. */
  const status = ref('idle')
  /** { done, notDone } of the tasks that have just expired, or null. */
  const expired = ref(null)
  /** The account the stored tasks belong to. */
  const loadedFor = ref(null)

  /** Never throws. What is already stored stays on screen while it refreshes. */
  async function load() {
    const userId = useAuthStore().user?.id ?? null
    if (loadedFor.value !== userId) {
      items.value = []
      expired.value = null
    }
    status.value = 'loading'
    try {
      const { data } = await http.get(API)
      items.value = data.tasks ?? []
      if (data.expired) expired.value = data.expired
      loadedFor.value = userId
      status.value = 'ready'
    } catch {
      status.value = 'error'
    }
  }

  async function add(text) {
    try {
      const { data } = await http.post(API, { text })
      items.value.push(data)
      return { ok: true }
    } catch (failure) {
      return failed(failure)
    }
  }

  /** The tick shows at once and is taken back if the server refuses it. */
  async function setDone(task, done) {
    task.done = done
    try {
      await http.put(`${API}/${task.id}`, { done })
      return { ok: true }
    } catch (failure) {
      task.done = !done
      if (failure?.response?.status === 404) await load()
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
    items.value = items.value.filter((task) => task.id !== id)
    return { ok: true }
  }

  const dismissExpired = () => (expired.value = null)

  return { items, status, expired, load, add, setDone, remove, dismissExpired }
})
