<script setup>
// A pop-up window with a title bar, for short forms. For "Are you sure?" use ConfirmDialog.
import {
  DialogClose,
  DialogContent,
  DialogOverlay,
  DialogPortal,
  DialogRoot,
  DialogTitle,
} from 'reka-ui'

import BaseIcon from './BaseIcon.vue'

const open = defineModel('open', { type: Boolean, default: false })
defineProps({
  title: { type: String, required: true },
  icon: { type: String, default: '' },
})
</script>

<template>
  <DialogRoot v-model:open="open">
    <DialogPortal>
      <DialogOverlay class="fixed inset-0 z-[1100] bg-scrim" />
      <DialogContent
        class="fixed top-1/2 left-1/2 z-[1101] flex max-h-[calc(100dvh-2rem)] w-[min(36rem,calc(100vw-2rem))] -translate-x-1/2 -translate-y-1/2 flex-col border-2 border-line bg-surface shadow-modal"
        :aria-describedby="undefined"
      >
        <div class="card-head flex-nowrap!">
          <DialogTitle class="t-label flex items-center gap-2">
            <BaseIcon v-if="icon" :name="icon" class="text-link" />
            {{ title }}
          </DialogTitle>
          <DialogClose
            class="flex size-9 shrink-0 items-center justify-center border-2 border-line hover:bg-highest"
            aria-label="Close"
          >
            <BaseIcon name="close" :size="18" />
          </DialogClose>
        </div>
        <div class="overflow-y-auto p-5">
          <slot />
        </div>
      </DialogContent>
    </DialogPortal>
  </DialogRoot>
</template>
