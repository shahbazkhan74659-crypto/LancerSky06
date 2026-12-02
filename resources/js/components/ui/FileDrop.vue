<script setup>
import { ref, useId } from 'vue'

import { validateFile } from '@/utils/files'

import BaseIcon from './BaseIcon.vue'

const props = defineProps({
  label: { type: String, required: true },
  hint: { type: String, required: true },
  types: { type: Array, required: true },
})
const emit = defineEmits(['select'])

const id = useId()
const error = ref('')
const dragging = ref(false)

function accept(file) {
  dragging.value = false
  if (!file) return
  error.value = validateFile(file, props.types)
  if (!error.value) emit('select', file)
}

function onChange(event) {
  accept(event.target.files?.[0])
  event.target.value = ''
}
</script>

<template>
  <div class="flex flex-col gap-2">
    <input :id="id" type="file" class="peer sr-only" :accept="types.join(',')" @change="onChange" />
    <label
      :for="id"
      class="flex cursor-pointer flex-col items-center gap-2 border-2 border-dashed border-line bg-well p-6 text-center peer-focus-visible:border-accent hover:bg-raised"
      :class="dragging && 'bg-raised'"
      @dragover.prevent="dragging = true"
      @dragleave="dragging = false"
      @drop.prevent="accept($event.dataTransfer.files?.[0])"
    >
      <span class="border-2 border-line bg-raised p-2 text-link">
        <BaseIcon name="cloud_upload" :size="24" />
      </span>
      <span class="t-label">{{ label }}</span>
      <span class="t-micro text-subtle">{{ hint }}</span>
    </label>
    <p v-if="error" class="t-micro text-danger" role="alert">{{ error }}</p>
  </div>
</template>
