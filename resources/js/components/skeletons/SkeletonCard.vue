<script setup>
// A card with an optional picture area on top (or on the left with `side`) and lines of text.
import SkeletonBlock from '@/components/ui/SkeletonBlock.vue'

import SkeletonLines from './SkeletonLines.vue'

defineProps({
  media: { type: String, default: '' }, // a height class such as 'h-40'; empty for no picture
  side: { type: Boolean, default: false }, // picture on the left, as in a row
  lines: { type: Number, default: 3 },
})
</script>

<template>
  <div class="card flex" :class="side ? 'flex-row' : 'flex-col'">
    <SkeletonBlock
      v-if="media"
      :class="[media, side ? 'w-40 shrink-0 sm:w-56' : 'w-full', 'border-line', side ? 'border-r-2' : 'border-b-2']"
    />
    <div class="flex flex-1 flex-col gap-3 p-5">
      <SkeletonBlock class="h-5 w-2/3" />
      <SkeletonLines :count="lines" />
      <div class="mt-1 flex gap-2">
        <SkeletonBlock class="h-6 w-16" />
        <SkeletonBlock class="h-6 w-20" />
      </div>
    </div>
  </div>
</template>
