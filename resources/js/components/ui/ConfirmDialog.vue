<script setup>
// "Are you sure?" before something that cannot be undone.
import {
  AlertDialogCancel,
  AlertDialogContent,
  AlertDialogDescription,
  AlertDialogOverlay,
  AlertDialogPortal,
  AlertDialogRoot,
  AlertDialogTitle,
} from 'reka-ui'

import BaseButton from './BaseButton.vue'

defineProps({
  open: Boolean,
  title: { type: String, required: true },
  message: { type: String, required: true },
  confirmLabel: { type: String, default: 'Delete' },
  confirmVariant: { type: String, default: 'dangerSolid' },
  busy: Boolean,
})
const emit = defineEmits(['confirm', 'cancel'])
</script>

<template>
  <AlertDialogRoot :open="open" @update:open="(value) => !value && emit('cancel')">
    <AlertDialogPortal>
      <AlertDialogOverlay class="fixed inset-0 z-[1100] bg-black/60" />
      <AlertDialogContent
        class="fixed top-1/2 left-1/2 z-[1101] flex w-[min(28rem,calc(100vw-2rem))] -translate-x-1/2 -translate-y-1/2 flex-col gap-4 border-2 border-line bg-surface p-5 shadow-modal"
      >
        <AlertDialogTitle class="t-h3 break-words">{{ title }}</AlertDialogTitle>
        <AlertDialogDescription class="text-sm text-muted">{{ message }}</AlertDialogDescription>
        <div class="flex flex-wrap justify-end gap-3">
          <AlertDialogCancel as-child>
            <BaseButton size="sm">Cancel</BaseButton>
          </AlertDialogCancel>
          <!-- Not an AlertDialogAction: the dialog stays until the deletion has finished. -->
          <BaseButton :variant="confirmVariant" size="sm" :loading="busy" @click="emit('confirm')">{{
            confirmLabel
          }}</BaseButton>
        </div>
      </AlertDialogContent>
    </AlertDialogPortal>
  </AlertDialogRoot>
</template>
