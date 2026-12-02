<script setup>
import BaseIcon from './BaseIcon.vue'

defineProps({
  title: { type: String, required: true },
  index: { type: String, default: '' },
  icon: { type: String, default: '' },
  subtitle: { type: String, default: '' },
  as: { type: String, default: 'h2' },
})
</script>

<template>
  <div class="card-head">
    <div class="min-w-0">
      <component :is="as" class="t-h2 flex items-center gap-2 text-base!">
        <span v-if="index" class="text-link">{{ index }}</span>
        <BaseIcon v-if="icon" :name="icon" class="text-link" />
        {{ title }}
      </component>
      <p v-if="subtitle" class="mt-0.5 text-xs text-muted">{{ subtitle }}</p>
    </div>
    <div v-if="$slots.default" class="flex flex-wrap items-center gap-2">
      <slot />
    </div>
  </div>
</template>
