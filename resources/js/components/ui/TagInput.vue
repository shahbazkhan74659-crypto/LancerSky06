<script setup>
import { ref, useId } from 'vue'

import BaseButton from './BaseButton.vue'
import BaseIcon from './BaseIcon.vue'

const model = defineModel({ type: Array, required: true })
const props = defineProps({
  label: { type: String, required: true },
  // Leave out for no limit.
  max: { type: Number, default: Infinity },
  placeholder: { type: String, default: 'Add a tag' },
  error: { type: String, default: '' },
  hint: { type: String, default: 'Press Enter or comma to add.' },
  noun: { type: String, default: 'tags' },
})

const id = useId()
const draft = ref('')
const message = ref('')

function add() {
  const value = draft.value.replace(/,/g, '').trim().slice(0, 40)
  if (!value) return
  if (model.value.length >= props.max) {
    message.value = `You can add up to ${props.max} ${props.noun}.`
    return
  }
  if (!model.value.some((item) => item.toLowerCase() === value.toLowerCase())) {
    model.value = [...model.value, value]
  }
  draft.value = ''
  message.value = ''
}

function remove(item) {
  model.value = model.value.filter((value) => value !== item)
  message.value = ''
}

function onKeydown(event) {
  if (event.key === 'Enter' || event.key === ',') {
    event.preventDefault()
    add()
  }
}
</script>

<template>
  <div class="flex flex-col gap-2">
    <div class="flex items-end justify-between gap-3">
      <label :for="id" class="t-label">{{ label }}</label>
      <span class="t-micro text-subtle">{{ model.length }}{{ max === Infinity ? '' : ` / ${max}` }} {{ noun }}</span>
    </div>
    <ul v-if="model.length" class="flex flex-wrap gap-2 border-2 border-line bg-well p-2">
      <li
        v-for="item in model"
        :key="item"
        class="t-micro flex items-center gap-1 border-2 border-line bg-raised py-1 pl-2"
      >
        {{ item }}
        <button
          type="button"
          class="flex px-1.5 hover:text-danger"
          :aria-label="`Remove ${item}`"
          @click="remove(item)"
        >
          <BaseIcon name="close" :size="14" />
        </button>
      </li>
    </ul>
    <div class="flex gap-2">
      <input
        :id="id"
        v-model="draft"
        class="control"
        type="text"
        maxlength="40"
        :placeholder="placeholder"
        :aria-invalid="!!error"
        @keydown="onKeydown"
      />
      <BaseButton icon="add" @click="add">Add</BaseButton>
    </div>
    <p v-if="error || message" class="t-micro text-danger" role="alert">{{ error || message }}</p>
    <p v-else class="text-xs text-subtle">{{ hint }}</p>
  </div>
</template>
