<script setup>
// One notification. New ones are highlighted and have a check button ("Mark as read"); read ones
// are calm. A tile with a `path` is a link to the thing; the daily-task tile is not.
import { computed } from 'vue'
import { RouterLink } from 'vue-router'

import BaseIcon from '@/components/ui/BaseIcon.vue'
import { clockTime, tileTime } from '@/utils/notificationTime'

const props = defineProps({
  item: { type: Object, required: true },
  // Shown as a read (calm) tile.
  read: { type: Boolean, default: false },
  // Just marked read: calms down and slides out.
  leaving: { type: Boolean, default: false },
})
defineEmits(['open', 'mark'])

// Share and Client Message are not live yet, so they have no entry here.
const TYPES = {
  like: { kicker: 'Like', icon: 'thumb_up' },
  comment: { kicker: 'Comment', icon: 'chat' },
  followUp: { kicker: 'Follow up', icon: 'phone_forwarded' },
  taskExpiry: { kicker: 'Daily tasks', icon: 'event_busy' },
}
const type = computed(() => TYPES[props.item.type] ?? TYPES.like)
const isNew = computed(() => props.item.unread && !props.read && !props.leaving)

const time = computed(() => {
  if (!props.read && props.item.type === 'followUp') return props.item.overdue ? 'Overdue' : 'Today'
  if (!props.read && props.item.type === 'taskExpiry') return clockTime(props.item.at)
  return tileTime(props.item.at)
})
const overdue = computed(() => !props.read && props.item.type === 'followUp' && props.item.overdue)
</script>

<template>
  <div
    class="relative flex items-start gap-2.5 border-2 p-2.5 text-ink transition duration-200"
    :class="[
      leaving
        ? 'translate-x-6 border-dashed border-line bg-raised opacity-45'
        : isNew
          ? 'border-accent bg-new-fill'
          : 'border-line bg-raised',
      item.path &&
        !leaving &&
        'hover:border-ink hover:shadow-[2px_2px_0_0_var(--shadow-accent)] has-[a:active]:translate-x-0.5 has-[a:active]:translate-y-0.5 has-[a:active]:bg-surface has-[a:active]:shadow-none',
    ]"
  >
    <component
      :is="item.path ? RouterLink : 'div'"
      :to="item.path"
      class="flex min-w-0 flex-1 items-start gap-2.5 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ink"
      @click.prevent="item.path && $emit('open', item)"
    >
      <span
        class="flex size-7 shrink-0 items-center justify-center border-2 border-line"
        :class="isNew ? 'bg-accent text-on-accent' : 'bg-surface text-ink'"
      >
        <BaseIcon :name="type.icon" :size="16" />
      </span>
      <span class="flex min-w-0 flex-1 flex-col gap-[3px]">
        <span class="flex items-center justify-between gap-1.5">
          <span class="t-micro inline-flex items-center gap-1.5 text-[10px] text-muted">
            <span v-if="isNew" class="inline-block size-2 border-[1.5px] border-line bg-accent" aria-label="New"></span>
            {{ type.kicker }}
          </span>
          <span class="shrink-0 text-[11px]" :class="overdue ? 'font-semibold text-danger' : 'text-muted'">{{ time }}</span>
        </span>
        <span class="text-[12.5px] leading-[1.38] font-medium text-ink">
          <template v-if="item.type === 'comment' && item.name">{{ item.name }}: {{ item.text }}</template>
          <template v-else>{{ item.text }}</template>
        </span>
        <span v-if="item.on" class="text-xs leading-[1.35] font-semibold text-link">on {{ item.on }}</span>
      </span>
    </component>
    <span v-if="isNew" class="group relative shrink-0">
      <button
        type="button"
        class="flex size-6 items-center justify-center border-2 border-line bg-surface text-ink hover:bg-raised focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink"
        aria-label="Mark as read"
        @click="$emit('mark', [...item.ids])"
      >
        <BaseIcon name="check" :size="15" />
      </button>
      <span
        class="pointer-events-none absolute right-0 bottom-[calc(100%+4px)] z-10 hidden border border-line bg-ink px-1.5 py-0.5 font-display text-[10px] font-bold whitespace-nowrap text-surface group-focus-within:block group-hover:block"
        role="tooltip"
        >Mark as read</span
      >
    </span>
  </div>
</template>
