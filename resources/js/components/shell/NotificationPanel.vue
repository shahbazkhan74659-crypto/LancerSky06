<script setup>
import { PopoverContent, PopoverPortal, PopoverRoot } from 'reka-ui'
import { onBeforeUnmount, onMounted, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'

import NotificationBell from './notifications/NotificationBell.vue'
import NotificationList from './notifications/NotificationList.vue'
import NotificationTabs from './notifications/NotificationTabs.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import { useOnline } from '@/composables/useOnline'
import { http } from '@/lib/http'
import { useNotificationsStore } from '@/stores/notifications'

const route = useRoute()
const open = ref(false)

const store = useNotificationsStore()

// Read again on every page, and close the panel.
watch(
  () => route.fullPath,
  () => {
    open.value = false
    store.load()
  },
  { immediate: true },
)

// The badge must appear when something happens, not when the bell is opened. So the list is also
// read after every successful change the app makes (a like, a comment, a follow-up), when the
// tab is looked at again, and every 30 seconds (for the scheduled reminders).
let timer = null
let soon = null
function refreshSoon() {
  clearTimeout(soon)
  soon = setTimeout(() => {
    if (!open.value) store.load()
  }, 400)
}
function onVisible() {
  if (document.visibilityState === 'visible') refreshSoon()
}
const interceptor = http.interceptors.response.use((response) => {
  const { method, url } = response.config
  if (method !== 'get' && !url?.startsWith('/api/notifications')) refreshSoon()
  return response
})

onMounted(() => {
  timer = setInterval(() => {
    if (document.visibilityState === 'visible' && !open.value) store.load()
  }, 30000)
  document.addEventListener('visibilitychange', onVisible)
})
onBeforeUnmount(() => {
  clearInterval(timer)
  clearTimeout(soon)
  document.removeEventListener('visibilitychange', onVisible)
  http.interceptors.response.eject(interceptor)
})

// Opening shows the new ones. Nothing is marked read by opening: only a click on a tile, its
// check button or "Mark all as read" does that.
watch(open, (isOpen) => {
  if (!isOpen) return
  store.tab = 'new'
  store.load()
})

const { online } = useOnline()
// Back online: read the list again at once.
watch(online, (isOnline) => {
  if (isOnline && open.value) retry()
})

function showTab(name) {
  store.tab = name
  retry()
}
function retry() {
  if (store.tab === 'read') store.loadRead()
  else store.load()
}

// A tile that opens a page is marked read first, then the page opens.
const router = useRouter()
async function openTile(item) {
  if (item.unread) await store.markRead([...item.ids])
  open.value = false
  router.push(item.path)
}
</script>

<template>
  <!-- modal: while the panel is open the page behind it does not scroll. -->
  <PopoverRoot v-model:open="open" modal>
    <NotificationBell :unread="store.unread" />
    <PopoverPortal>
      <PopoverContent
        align="end"
        :side-offset="6"
        :collision-padding="8"
        class="z-[1050] flex max-h-[min(24rem,var(--reka-popover-content-available-height))] w-80 max-w-[calc(100vw-1rem)] flex-col overflow-hidden border-2 border-line bg-surface text-ink shadow-[4px_4px_0_0_var(--line)] outline-none"
        aria-label="Notifications"
      >
        <div class="flex shrink-0 items-center justify-between gap-2 border-b-2 border-line bg-surface px-3 py-2.5">
          <p class="flex items-baseline gap-2">
            <span class="t-micro text-[11px] text-ink">Notifications</span>
            <span v-if="store.status === 'ready'" class="text-[11px] font-semibold text-muted">{{ store.unread }} new</span>
          </p>
          <button
            v-if="store.tab === 'new'"
            type="button"
            class="border-2 border-transparent px-1.5 py-[3px] font-display text-[11px] font-bold text-link hover:border-line hover:bg-raised hover:text-ink focus-visible:border-line focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-ink disabled:cursor-not-allowed disabled:text-muted disabled:opacity-50 disabled:hover:border-transparent disabled:hover:bg-transparent"
            :disabled="!store.unread"
            @click="store.markRead()"
          >
            Mark all as read
          </button>
        </div>
        <p
          v-if="store.markFailed"
          class="flex shrink-0 items-center gap-1.5 border-b-2 border-danger bg-danger-wash px-3 py-1.5 text-xs font-semibold text-danger"
          role="alert"
        >
          <BaseIcon name="warning" :size="16" />
          Could not mark as read. Try again.
        </p>

        <NotificationList
          :tab="store.tab"
          :items="store.tab === 'read' ? store.readItems : store.items"
          :status="store.tab === 'read' ? store.readStatus : store.status"
          :has-more="store.hasMore"
          :online="online"
          :leaving="store.leaving"
          @open="openTile"
          @mark="store.markRead($event)"
          @retry="retry"
          @more="store.loadRead({ more: true })"
        />

        <NotificationTabs :tab="store.tab" :unread="store.unread" @select="showTab" />
      </PopoverContent>
    </PopoverPortal>
  </PopoverRoot>
</template>
