<script setup>
import { PopoverContent, PopoverPortal, PopoverRoot, PopoverTrigger } from 'reka-ui'
import { onBeforeUnmount, onMounted, ref, watch } from 'vue'
import { RouterLink, useRoute } from 'vue-router'

import BaseIcon from '@/components/ui/BaseIcon.vue'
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

// Opening reads the latest list, then counts it as seen.
watch(open, async (isOpen) => {
  if (!isOpen) return
  await store.load()
  if (store.status === 'ready') await store.markRead()
})

const TYPES = {
  like: { heading: 'Like', icon: 'thumb_up' },
  comment: { heading: 'Comment', icon: 'chat' },
  share: { heading: 'Share', icon: 'share' },
  taskExpiry: { heading: 'Daily Task Expiry', icon: 'event_busy' },
  clientMessage: { heading: 'Client Message', icon: 'mail' },
  followUp: { heading: 'Follow Up Reminder', icon: 'phone_forwarded' },
}
</script>

<template>
  <!-- modal: while the panel is open the page behind it does not scroll. -->
  <PopoverRoot v-model:open="open" modal>
    <PopoverTrigger
      class="relative flex size-9 shrink-0 items-center justify-center text-muted hover:bg-raised hover:text-ink data-[state=open]:bg-raised data-[state=open]:text-ink"
      :aria-label="`Notifications, ${store.unread} unread`"
    >
      <BaseIcon name="notifications" :size="20" />
      <span
        v-if="store.unread"
        class="absolute top-1 right-1 flex h-3.5 min-w-3.5 items-center justify-center bg-accent px-0.5 font-display text-[9px] leading-none font-bold text-on-accent"
        aria-hidden="true"
        >{{ store.unread }}</span
      >
    </PopoverTrigger>
    <PopoverPortal>
      <PopoverContent
        align="end"
        :side-offset="6"
        :collision-padding="8"
        class="z-[1050] flex max-h-[min(24rem,var(--reka-popover-content-available-height))] w-80 max-w-[calc(100vw-1rem)] flex-col border-2 border-line bg-surface shadow-modal outline-none"
        aria-label="Notifications"
      >
        <p class="t-label shrink-0 border-b-2 border-line bg-raised px-3 py-2">Notifications</p>
        <ul v-if="store.items.length" class="scroll-area flex min-h-0 flex-col gap-1.5 overscroll-contain p-1.5">
          <li v-for="item in store.items" :key="item.id" class="shrink-0">
            <component
              :is="item.path ? RouterLink : 'div'"
              :to="item.path"
              class="flex gap-2.5 border-2 border-line bg-raised px-2.5 py-2"
              :class="item.path && 'hover:border-ink focus-visible:border-ink focus-visible:outline-none'"
              @click="item.path && (open = false)"
            >
              <BaseIcon :name="TYPES[item.type].icon" :size="16" class="mt-0.5 shrink-0 text-link" />
              <div class="min-w-0 flex-1">
                <p class="t-label">{{ TYPES[item.type].heading }}</p>
                <p v-if="item.type === 'comment' && item.name" class="mt-0.5 truncate text-xs text-muted">
                  <span class="font-bold text-ink">{{ item.name }}</span
                  >: {{ item.text }}
                </p>
                <p v-else class="mt-0.5 text-xs text-muted">{{ item.text }}</p>
                <p v-if="item.on" class="mt-0.5 truncate text-xs text-muted">on {{ item.on }}</p>
              </div>
            </component>
          </li>
        </ul>
        <p v-else class="px-3 py-6 text-center text-xs text-muted" role="status">
          {{
            store.status === 'error'
              ? 'Notifications could not be loaded. Close and open to try again.'
              : store.status === 'ready'
                ? "You're all caught up."
                : 'Loading…'
          }}
        </p>
      </PopoverContent>
    </PopoverPortal>
  </PopoverRoot>
</template>
