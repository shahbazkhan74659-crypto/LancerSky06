<script setup>
import { ToastClose, ToastProvider, ToastRoot, ToastTitle, ToastViewport } from 'reka-ui'

import { dismissToast, toasts } from '@/composables/useToast'

import BaseIcon from './BaseIcon.vue'

const TONES = {
  success: { icon: 'check_circle', class: 'text-success' },
  danger: { icon: 'error', class: 'text-danger' },
  primary: { icon: 'info', class: 'text-link' },
}
</script>

<template>
  <ToastProvider swipe-direction="right" :duration="4000">
    <ToastRoot
      v-for="toast in toasts"
      :key="toast.id"
      class="flex items-center gap-3 border-2 border-line bg-surface p-3 shadow-modal"
      @update:open="(open) => !open && dismissToast(toast.id)"
    >
      <BaseIcon :name="TONES[toast.tone].icon" :class="TONES[toast.tone].class" />
      <ToastTitle class="t-label flex-1">{{ toast.title }}</ToastTitle>
      <ToastClose class="flex size-8 items-center justify-center" aria-label="Dismiss">
        <BaseIcon name="close" :size="16" />
      </ToastClose>
    </ToastRoot>
    <ToastViewport
      class="fixed right-0 bottom-0 z-[1300] flex w-full max-w-sm flex-col gap-3 p-4 outline-none"
    />
  </ToastProvider>
</template>
