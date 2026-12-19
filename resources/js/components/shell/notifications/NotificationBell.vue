<script setup>
// The bell in the header: a square button with a yellow square badge counting the new entries.
// It sits inside the panel's PopoverRoot, which gives it its open / closed state.
import { PopoverTrigger } from 'reka-ui'
import { computed } from 'vue'

import BaseIcon from '@/components/ui/BaseIcon.vue'

const props = defineProps({
  unread: { type: Number, default: 0 },
})

const badge = computed(() => (props.unread > 99 ? '99+' : String(props.unread)))
</script>

<template>
  <PopoverTrigger
    class="relative flex size-9 shrink-0 items-center justify-center border-2 border-line bg-surface text-ink hover:bg-raised focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink data-[state=open]:bg-ink data-[state=open]:text-surface dark:data-[state=open]:bg-raised dark:data-[state=open]:text-ink"
    :aria-label="`Notifications, ${unread} new`"
  >
    <BaseIcon name="notifications" :size="20" />
    <span
      v-if="unread"
      class="absolute -top-1.5 -right-1.5 flex h-[18px] min-w-[18px] items-center justify-center border-2 border-line bg-accent px-1 font-display text-[10px] leading-none font-bold text-on-accent"
      aria-hidden="true"
      >{{ badge }}</span
    >
  </PopoverTrigger>
</template>
