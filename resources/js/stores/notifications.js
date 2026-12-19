// What the header bell shows, read from the server. An item is { id, ids, type, text, unread }.
// `items` are the new ones (highlighted); `readItems` are the earlier ones (Marked Read), read
// 10 at a time as the list is scrolled.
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

  const readItems = ref([])
  const readStatus = ref('idle')
  const hasMore = ref(false)
  /** Which tab the panel shows: 'new' or 'read'. */
  const tab = ref('new')
  /** True after "Mark as read" failed, until the next one works. */
  const markFailed = ref(false)
  /** Ids of entries that are calming down and sliding out of New (just marked read). */
  const leaving = ref([])

  function forgetRead() {
    readItems.value = []
    readStatus.value = 'idle'
    hasMore.value = false
  }

  /** The new ones and the badge. Never throws. What is already stored stays on screen while it refreshes. */
  async function load() {
    const userId = useAuthStore().user?.id ?? null
    if (loadedFor.value !== userId) {
      items.value = []
      unread.value = 0
      forgetRead()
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

  /** The next 10 Marked Read entries (the first 10 when `more` is false). Never throws. */
  async function loadRead({ more = false } = {}) {
    if (readStatus.value === 'loading') return
    if (more && !hasMore.value) return
    if (!more) forgetRead()
    const offset = more ? readItems.value.length : 0
    readStatus.value = 'loading'
    try {
      const { data } = await http.get(API, { params: { tab: 'read', offset } })
      readItems.value = [...readItems.value, ...(data.items ?? [])]
      hasMore.value = Boolean(data.has_more)
      unread.value = data.unread ?? unread.value
      readStatus.value = 'ready'
    } catch {
      readStatus.value = 'error'
    }
  }

  /**
   * Marks the given notifications read (every one when `ids` is left out). The tiles calm down and
   * slide out of New, and Marked Read is read again the next time it is shown. A failure leaves
   * them new and sets `markFailed`.
   */
  async function markRead(ids) {
    if (!unread.value) return true
    try {
      await http.post(`${API}/read`, ids ? { ids } : {})
      markFailed.value = false
      const gone = ids ? new Set(ids) : null
      const going = items.value.filter((item) => !gone || item.ids.every((id) => gone.has(id)))
      leaving.value = going.map((item) => item.id)
      if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) await new Promise((r) => setTimeout(r, 220))
      const goneKeys = new Set(leaving.value)
      items.value = items.value.filter((item) => !goneKeys.has(item.id))
      unread.value = items.value.length
      leaving.value = []
      forgetRead()
      return true
    } catch {
      markFailed.value = true
      return false
    }
  }

  return { items, unread, status, readItems, readStatus, hasMore, tab, markFailed, leaving, load, loadRead, markRead }
})
