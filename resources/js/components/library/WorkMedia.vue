<script setup>
// The picture of a work, filling whatever frame its parent gives it. A logo is shown whole on a
// plain backdrop; everything else fills the frame. A video also shows a play mark and its length.
import BaseIcon from '@/components/ui/BaseIcon.vue'

defineProps({ work: { type: Object, required: true } })
</script>

<template>
  <div class="relative overflow-hidden bg-well">
    <video
      v-if="work.video"
      :src="work.video"
      class="absolute inset-0 size-full object-cover"
      preload="metadata"
      muted
      playsinline
      :aria-label="work.title"
    />
    <img
      v-else
      :src="work.image"
      :alt="work.title"
      class="absolute inset-0 size-full"
      :class="work.type === 'logo' ? 'object-contain p-6' : 'object-cover'"
    />
    <template v-if="work.type === 'video'">
      <span class="pointer-events-none absolute inset-0 flex items-center justify-center">
        <span class="flex size-10 items-center justify-center border-2 border-ink bg-surface">
          <BaseIcon name="play_arrow" :size="24" />
        </span>
      </span>
      <span v-if="work.duration" class="t-micro absolute right-2 bottom-2 border border-line bg-well px-1.5 py-0.5">
        {{ work.duration }}
      </span>
    </template>
  </div>
</template>
