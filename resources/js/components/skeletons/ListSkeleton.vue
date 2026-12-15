<script setup>
// The loading shape of a list page: an optional featured card, then cards laid out as a grid of
// `columns` or as full-width rows (`rows`).
import LoadingRegion from '@/components/ui/LoadingRegion.vue'

import SkeletonCard from './SkeletonCard.vue'

defineProps({
  label: { type: String, default: 'Loading…' },
  featured: { type: Boolean, default: false },
  rows: { type: Boolean, default: false },
  columns: { type: Number, default: 3 },
  count: { type: Number, default: 6 },
})
</script>

<template>
  <LoadingRegion :label="label" class="flex flex-col gap-6">
    <SkeletonCard v-if="featured" media="h-56" side :lines="4" />
    <div v-if="rows" class="flex flex-col gap-5">
      <SkeletonCard v-for="n in count" :key="n" media="h-32" side :lines="2" />
    </div>
    <div
      v-else
      class="grid gap-5"
      :class="{
        'sm:grid-cols-2': columns >= 2,
        'lg:grid-cols-3': columns >= 3,
      }"
    >
      <SkeletonCard v-for="n in count" :key="n" media="h-40" :lines="2" />
    </div>
  </LoadingRegion>
</template>
