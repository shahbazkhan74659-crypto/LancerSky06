<script setup>
// A list of rows the user can add to, reorder and remove from. The row's own inputs come from
// the default slot as { item, index }. Each item needs a unique `id`; `create` returns a new one.
// The last remaining row cannot be removed.
import { computed } from 'vue'

import BaseIcon from './BaseIcon.vue'

const model = defineModel({ type: Array, required: true })
const props = defineProps({
  create: { type: Function, required: true },
  max: { type: Number, required: true },
  // Singular name of a row, used in the button and screen reader labels.
  noun: { type: String, required: true },
})

const isFull = computed(() => model.value.length >= props.max)

function add() {
  if (!isFull.value) model.value = [...model.value, props.create()]
}

function remove(index) {
  model.value = model.value.filter((_, i) => i !== index)
}

function move(index, step) {
  const rows = [...model.value]
  const [row] = rows.splice(index, 1)
  rows.splice(index + step, 0, row)
  model.value = rows
}

const button =
  'flex size-9 items-center justify-center border-2 border-line bg-raised text-muted hover:text-ink disabled:cursor-not-allowed disabled:opacity-40'
</script>

<template>
  <div class="flex flex-col gap-3">
    <ol class="flex flex-col gap-3">
      <li v-for="(item, index) in model" :key="item.id" class="border-2 border-line bg-well">
        <div class="flex items-center justify-between gap-3 border-b-2 border-line px-3 py-2">
          <span class="t-micro text-link">{{ noun }} {{ String(index + 1).padStart(2, '0') }}</span>
          <span class="flex gap-1">
            <button
              type="button"
              :class="button"
              :disabled="index === 0"
              :aria-label="`Move ${noun} ${index + 1} up`"
              @click="move(index, -1)"
            >
              <BaseIcon name="arrow_upward" :size="16" />
            </button>
            <button
              type="button"
              :class="button"
              :disabled="index === model.length - 1"
              :aria-label="`Move ${noun} ${index + 1} down`"
              @click="move(index, 1)"
            >
              <BaseIcon name="arrow_downward" :size="16" />
            </button>
            <button
              type="button"
              :class="[button, 'enabled:hover:text-danger']"
              :disabled="model.length === 1"
              :aria-label="`Remove ${noun} ${index + 1}`"
              @click="remove(index)"
            >
              <BaseIcon name="close" :size="16" />
            </button>
          </span>
        </div>
        <div class="p-3">
          <slot :item="item" :index="index" />
        </div>
      </li>
    </ol>
    <button
      type="button"
      class="t-label flex min-h-11 items-center justify-center gap-2 border-2 border-dashed border-line px-4 text-link hover:bg-raised disabled:cursor-not-allowed disabled:opacity-40"
      :disabled="isFull"
      @click="add"
    >
      <BaseIcon name="add" :size="18" /> Add {{ noun }}
    </button>
  </div>
</template>
