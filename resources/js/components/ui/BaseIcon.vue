<script setup>
import { computed } from 'vue'

import { icons } from './icons'

const props = defineProps({
  name: { type: String, required: true },
  size: { type: [Number, String], default: 20 },
  label: { type: String, default: '' },
})

const markup = computed(() => icons[props.name] ?? icons.help_center)
</script>

<template>
  <span
    class="base-icon"
    :style="{ fontSize: `${size}px` }"
    :role="label ? 'img' : undefined"
    :aria-label="label || undefined"
    :aria-hidden="label ? undefined : 'true'"
    v-html="markup"
  />
</template>

<style>
.base-icon {
  display: inline-flex;
  flex-shrink: 0;
  width: 1em;
  height: 1em;
  line-height: 1;
}
.base-icon svg {
  width: 1em;
  height: 1em;
  fill: currentColor;
}
</style>
