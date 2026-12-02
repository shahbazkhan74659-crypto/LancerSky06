<script setup>
// Stands in for the map on the Browse page until a map is connected. It takes the same
// props and exposes the same methods as the map component will, so swapping it in later
// needs no change in the page.
import BaseIcon from '@/components/ui/BaseIcon.vue'

defineProps({
  points: { type: Array, default: () => [] },
  selected: { type: String, default: '' },
  label: { type: String, required: true },
})
defineEmits(['select'])

defineExpose({ zoomIn: () => {}, zoomOut: () => {}, reset: () => {} })
</script>

<template>
  <div
    class="flex h-full min-h-80 w-full flex-col items-center justify-center gap-2 bg-well p-6 text-center"
    role="region"
    :aria-label="label"
  >
    <BaseIcon name="map" :size="40" class="text-link" />
    <p class="t-h3 uppercase">Map comes later</p>
    <p class="max-w-xs text-sm text-muted">
      The map is not connected yet.
      {{
        points.length
          ? `Use the list to browse the ${points.length} businesses.`
          : 'There are no businesses to show.'
      }}
    </p>
  </div>
</template>
