<script setup>
// A drawn stand-in for a stored picture: no experience image is saved yet, so only the file's
// name and size can be shown.
import BaseIcon from '@/components/ui/BaseIcon.vue'
import { formatBytes } from '@/utils/format'

defineProps({
  image: { type: Object, required: true },
  title: { type: String, required: true },
  icon: { type: String, default: 'image' },
})
</script>

<template>
  <div
    class="flex aspect-video min-w-0 flex-1 flex-col items-center justify-center gap-2 border-2 border-line bg-raised p-4 text-center"
    role="img"
    :aria-label="`Placeholder for ${title}`"
  >
    <BaseIcon :name="icon" :size="40" class="text-link" />
    <p class="t-h3 break-words">{{ title }}</p>
    <p class="t-micro break-all text-subtle">{{ image.name }} · {{ formatBytes(image.size) }}</p>
  </div>
</template>
