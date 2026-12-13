<script setup>
// The picture of a work, filling whatever frame its parent gives it. A logo is shown whole on a
// plain backdrop; everything else fills the frame. A video also shows a play mark and its length.
// On the work's own page (`whole`) nothing is cropped and a video file gets the browser's player.
import BaseIcon from '@/components/ui/BaseIcon.vue'

defineProps({ work: { type: Object, required: true }, whole: Boolean, small: Boolean })
</script>

<template>
  <div class="relative overflow-hidden bg-well">
    <video
      v-if="work.video"
      :src="work.video"
      class="absolute inset-0 size-full"
      :class="whole ? 'object-contain' : 'object-cover'"
      preload="metadata"
      :controls="whole"
      :muted="!whole"
      playsinline
      :aria-label="work.title"
    />
    <img
      v-else
      :src="work.image"
      :alt="small ? '' : work.title"
      class="absolute inset-0 size-full"
      :class="[whole || work.type === 'logo' ? 'object-contain' : 'object-cover', work.type === 'logo' && (small ? 'p-2' : 'p-6')]"
    />
    <template v-if="work.type === 'video' && !(whole && work.video)">
      <span class="pointer-events-none absolute inset-0 flex items-center justify-center">
        <span
          class="flex items-center justify-center border-2 border-ink bg-surface"
          :class="small ? 'size-6' : 'size-10'"
        >
          <BaseIcon name="play_arrow" :size="small ? 16 : 24" />
        </span>
      </span>
      <span v-if="work.duration" class="t-micro absolute border border-line bg-well px-1.5 py-0.5"
        :class="small ? 'right-0.5 bottom-0.5' : 'right-2 bottom-2'"
      >
        {{ work.duration }}
      </span>
    </template>
  </div>
</template>
