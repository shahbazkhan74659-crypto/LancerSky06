<script setup>
import BaseIcon from '@/components/ui/BaseIcon.vue'
import { useTheme } from '@/composables/useTheme'

const { theme } = useTheme()
const OPTIONS = [
  { value: 'dark', short: 'D', icon: 'dark_mode', label: 'Dark theme' },
  { value: 'light', short: 'L', icon: 'light_mode', label: 'Light theme' },
]
</script>

<template>
  <div
    class="flex border-2 border-line bg-well p-0.5 shadow-primary"
    role="group"
    aria-label="Theme"
  >
    <button
      v-for="option in OPTIONS"
      :key="option.value"
      type="button"
      class="flex size-7 items-center justify-center text-muted hover:text-ink aria-pressed:bg-primary aria-pressed:text-on-primary"
      :aria-pressed="theme === option.value"
      :aria-label="option.label"
      :title="option.label"
      @click="theme = option.value"
    >
      <BaseIcon :name="option.icon" :size="16" />
    </button>
  </div>
</template>
