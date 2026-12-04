<script setup>
import { ToggleGroupItem, ToggleGroupRoot } from 'reka-ui'

import BaseIcon from './BaseIcon.vue'

const model = defineModel({ type: String, required: true })
defineProps({
  options: { type: Array, required: true },
  label: { type: String, required: true },
  block: Boolean,
  disabled: Boolean,
})

// A segmented control always keeps one option selected.
const select = (value) => value && (model.value = value)
</script>

<template>
  <ToggleGroupRoot
    :model-value="model"
    type="single"
    :disabled="disabled"
    :aria-label="label"
    class="inline-flex max-w-full flex-wrap gap-1 border-2 border-line bg-well p-1"
    :class="block && 'w-full'"
    @update:model-value="select"
  >
    <ToggleGroupItem
      v-for="option in options"
      :key="option.value"
      :value="option.value"
      class="t-micro flex min-h-8 items-center justify-center gap-1.5 px-3 py-1 text-muted hover:text-ink data-[state=on]:bg-primary data-[state=on]:text-on-primary disabled:cursor-not-allowed disabled:data-[state=off]:opacity-40"
      :class="block && 'flex-1'"
    >
      <BaseIcon v-if="option.icon" :name="option.icon" :size="15" />
      {{ option.label }}
      <span v-if="option.count !== undefined" class="border border-current px-1">{{
        option.count
      }}</span>
    </ToggleGroupItem>
  </ToggleGroupRoot>
</template>
