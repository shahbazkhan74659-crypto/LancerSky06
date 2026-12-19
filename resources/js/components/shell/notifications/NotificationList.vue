<script setup>
// What fills the panel under its header: the list of tiles, or one of its other states
// (loading skeleton, empty, error, offline). The Marked Read tab has day headings, a loader row
// for the next 10 and an end line.
import { computed } from 'vue'

import BaseIcon from '@/components/ui/BaseIcon.vue'
import SkeletonBlock from '@/components/ui/SkeletonBlock.vue'
import NotificationState from './NotificationState.vue'
import NotificationTile from './NotificationTile.vue'
import { dayHeading } from '@/utils/notificationTime'

const props = defineProps({
  // 'new' or 'read'
  tab: { type: String, required: true },
  items: { type: Array, required: true },
  // 'idle', 'loading', 'ready' or 'error' for the tab shown
  status: { type: String, required: true },
  hasMore: { type: Boolean, default: false },
  online: { type: Boolean, default: true },
  leaving: { type: Array, default: () => [] },
})
const emit = defineEmits(['open', 'mark', 'retry', 'more'])

const isRead = computed(() => props.tab === 'read')

// The Marked Read tiles with a heading in front of each new day.
const rows = computed(() => {
  if (!isRead.value) return props.items.map((item) => ({ item, key: item.id }))
  const out = []
  let last = ''
  for (const item of props.items) {
    const heading = dayHeading(item.at)
    if (heading !== last) out.push({ heading, key: `day-${heading}-${item.id}` })
    last = heading
    out.push({ item, key: item.id })
  }
  return out
})

// The next 10 come when the list is scrolled to its end.
function onScroll(event) {
  const box = event.target
  if (box.scrollTop + box.clientHeight >= box.scrollHeight - 40) emit('more')
}
</script>

<template>
  <ul
    v-if="items.length"
    class="scroll-area flex min-h-0 flex-1 flex-col gap-2 overscroll-contain bg-surface p-2.5"
    @scroll.passive="isRead && onScroll($event)"
  >
    <template v-for="row in rows" :key="row.key">
      <li
        v-if="row.heading"
        class="t-micro shrink-0 border-b-[1.5px] border-line px-0.5 pt-1 pb-0.5 text-[10px] text-muted"
      >
        {{ row.heading }}
      </li>
      <li v-else class="shrink-0">
        <NotificationTile
          :item="row.item"
          :read="isRead"
          :leaving="leaving.includes(row.item.id)"
          @open="emit('open', $event)"
          @mark="emit('mark', $event)"
        />
      </li>
    </template>
    <li
      v-if="isRead && status === 'loading'"
      class="t-micro flex shrink-0 items-center justify-center gap-2 border-2 border-dashed border-line bg-raised px-2.5 py-2 text-[11px] text-muted"
      role="status"
    >
      <BaseIcon name="progress_activity" :size="16" class="animate-spin" />
      Loading next 10…
    </li>
    <li
      v-else-if="isRead && !hasMore && status === 'ready'"
      class="shrink-0 border-t-[1.5px] border-line px-2 py-2.5 text-center text-xs text-muted"
    >
      That is everything from the last 6 months.
    </li>
  </ul>

  <NotificationState
    v-else-if="!online"
    icon="wifi_off"
    title="You are offline."
    note="Reconnect to check for new notifications."
    retry
    @retry="emit('retry')"
  />
  <NotificationState
    v-else-if="status === 'error'"
    icon="error"
    tone="danger"
    title="Notifications could not be loaded."
    retry
    @retry="emit('retry')"
  />
  <NotificationState
    v-else-if="status === 'ready' && !isRead"
    icon="check"
    tone="success"
    title="No new notifications."
    note="You're all caught up."
  />
  <NotificationState v-else-if="status === 'ready'" icon="inbox" title="Nothing marked read yet." />

  <!-- Loading: three skeleton tiles. -->
  <div v-else class="flex flex-col gap-2 bg-surface p-2.5" role="status" aria-label="Loading notifications">
    <div v-for="n in 3" :key="n" class="flex gap-2.5 border-2 border-line bg-raised p-2.5">
      <SkeletonBlock class="size-7 shrink-0" />
      <div class="flex flex-1 flex-col gap-1.5">
        <SkeletonBlock class="h-2 w-2/5" />
        <SkeletonBlock class="h-2.5 w-[90%]" />
        <SkeletonBlock v-if="n !== 2" class="h-2.5 w-[65%]" />
      </div>
    </div>
  </div>
</template>
