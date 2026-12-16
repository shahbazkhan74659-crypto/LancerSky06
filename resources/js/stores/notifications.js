// What the header bell shows, read from the server. An item is { id, type, text, unread }.
import { defineStore } from 'pinia'
import { ref } from 'vue'

import { http } from '@/lib/http'
import { useAuthStore } from '@/stores/auth'

const API = '/api/notifications'

export const useNotificationsStore = defineStore('notifications', () => {
  const items = ref([])
  const unread = ref(0)
  /** 'idle' before the first load, then 'loading', 'ready' or 'error'. */
  const status = ref('idle')
  /** The account the stored notifications belong to. */
  const loadedFor = ref(null)

  /** Never throws. What is already stored stays on screen while it refreshes. */
  async function load() {
    const userId = useAuthStore().user?.id ?? null
    if (loadedFor.value !== userId) {
      items.value = []
      unread.value = 0
    }
    status.value = 'loading'
    try {
      const { data } = await http.get(API)
      items.value = data.items ?? []
      unread.value = data.unread ?? 0
      loadedFor.value = userId
      status.value = 'ready'
    } catch {
      status.value = 'error'
    }
  }

  /** Clears the badge. The tiles stay as they are on screen; a failure leaves them unread. */
  async function markRead() {
    if (!unread.value) return
    try {
      await http.post(`${API}/read`)
      unread.value = 0
    } catch {
      // Still unread on the server, so the next load shows the badge again.
    }
  }

  return { items, unread, status, load, markRead }
})
