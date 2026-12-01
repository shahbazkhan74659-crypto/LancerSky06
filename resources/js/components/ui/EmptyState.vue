<script setup>
import BaseIcon from './BaseIcon.vue'

defineProps({
  icon: { type: String, default: 'folder_off' },
  title: { type: String, required: true },
  message: { type: String, default: '' },
  eyebrow: { type: String, default: '' },
  as: { type: String, default: 'h2' },
})
</script>

<template>
  <div class="card flex flex-col items-center gap-3 px-6 py-12 text-center">
    <span class="border-2 border-line bg-raised p-4 text-link">
      <BaseIcon :name="icon" :size="40" />
    </span>
    <p v-if="eyebrow" class="t-micro text-accent-ink">{{ eyebrow }}</p>
    <component :is="as" class="t-h2">{{ title }}</component>
    <p v-if="message" class="max-w-md text-sm text-muted">{{ message }}</p>
    <div v-if="$slots.default" class="mt-2 flex flex-wrap justify-center gap-3">
      <slot />
    </div>
  </div>
</template>
