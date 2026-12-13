<script setup>
// The one file of a work: a drop zone while there is none, then its preview with Replace and
// Remove. Images up to 10 MB, MP4 video up to 100 MB. A picked file is sent on Save.
import { computed, ref, useId, watch } from 'vue'

import BaseButton from '@/components/ui/BaseButton.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import { formatBytes } from '@/utils/format'

const MB = 1024 * 1024

const media = defineModel({ type: Object, default: null })
const props = defineProps({
  video: Boolean,
  error: { type: String, default: '' },
})

const id = useId()
const input = ref(null)
const refused = ref('')
const dragging = ref(false)

const rules = computed(() =>
  props.video
    ? { types: ['video/mp4'], max: 100, text: 'MP4 only · max 100 MB', wrong: 'Use an MP4 file.' }
    : {
        types: ['image/jpeg', 'image/png'],
        max: 10,
        text: 'JPG, JPEG or PNG · max 10 MB',
        wrong: 'Use a JPG, JPEG or PNG file.',
      },
)
const problem = computed(() => refused.value || props.error)
watch(
  () => props.video,
  () => (refused.value = ''),
)

function accept(file) {
  dragging.value = false
  if (!file) return
  const { types, max, wrong } = rules.value
  if (!types.includes(file.type)) {
    refused.value = wrong
  } else if (file.size > max * MB) {
    // Rounded up, so a file just over the limit never reads as equal to it.
    const size = Math.ceil((file.size / MB) * 10) / 10
    refused.value = `This file is ${size} MB. ${props.video ? 'Videos' : 'Images'} can be at most ${max} MB.`
  } else {
    refused.value = ''
    media.value = {
      file,
      url: URL.createObjectURL(file),
      isVideo: props.video,
      name: file.name,
      size: file.size,
      duration: '',
    }
  }
}

function onChange(event) {
  accept(event.target.files?.[0])
  event.target.value = ''
}

function readDuration(event) {
  const seconds = Math.round(event.target.duration)
  if (Number.isFinite(seconds)) {
    media.value.duration = `${Math.floor(seconds / 60)}:${String(seconds % 60).padStart(2, '0')}`
  }
}

function remove() {
  refused.value = ''
  media.value = null
}
</script>

<template>
  <div
    class="flex flex-1 flex-col gap-4"
    @dragover.prevent="dragging = true"
    @dragleave="dragging = false"
    @drop.prevent="accept($event.dataTransfer.files?.[0])"
  >
    <input
      :id="id"
      ref="input"
      type="file"
      class="peer sr-only"
      :accept="rules.types.join(',')"
      @change="onChange"
    />

    <label
      v-if="!media"
      :for="id"
      class="flex min-h-64 flex-1 cursor-pointer flex-col items-center justify-center gap-2 border-2 border-dashed bg-well p-6 text-center peer-focus-visible:border-accent hover:border-primary"
      :class="problem ? 'border-danger' : dragging ? 'border-primary' : 'border-line'"
      :data-invalid="problem ? '' : undefined"
    >
      <span
        class="border bg-raised p-3"
        :class="problem ? 'border-danger text-danger' : 'border-line text-link'"
      >
        <BaseIcon :name="problem ? 'error' : 'upload_file'" :size="24" />
      </span>
      <span class="t-h3">Drag a file here or browse</span>
      <span class="t-label text-muted">{{ rules.text }}</span>
    </label>

    <template v-else>
      <div
        class="relative min-h-48 flex-1 border-2 bg-well"
        :class="dragging ? 'border-primary' : 'border-line'"
      >
        <video
          v-if="media.isVideo"
          :key="media.url"
          :src="media.url"
          class="absolute inset-0 size-full object-contain"
          controls
          preload="metadata"
          @loadedmetadata="readDuration"
        />
        <template v-else>
          <img :src="media.url" alt="Preview" class="absolute inset-0 size-full object-contain" />
          <span v-if="video" class="absolute inset-0 flex items-center justify-center">
            <span class="flex size-10 items-center justify-center border-2 border-ink bg-surface">
              <BaseIcon name="play_arrow" :size="24" />
            </span>
          </span>
        </template>
      </div>
      <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="min-w-0">
          <span class="t-label block break-all normal-case">{{ media.name || 'Current file' }}</span>
          <span v-if="media.size" class="t-micro text-muted">{{ formatBytes(media.size) }}</span>
        </p>
        <div class="flex gap-3">
          <BaseButton size="sm" @click="input.click()">Replace</BaseButton>
          <BaseButton variant="danger" size="sm" @click="remove">Remove</BaseButton>
        </div>
      </div>
    </template>

    <p v-if="problem" class="flex items-center gap-2 text-sm text-danger" role="alert">
      <BaseIcon name="warning" :size="18" /> {{ problem }}
    </p>
    <p class="text-sm text-subtle">
      Images: JPG, JPEG, PNG up to 10 MB · Video: MP4 up to 100 MB
    </p>
  </div>
</template>
