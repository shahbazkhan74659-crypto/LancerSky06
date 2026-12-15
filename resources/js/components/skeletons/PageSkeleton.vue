<script setup>
// The loading shape of a whole page, between the header and the footer: the optional strip, the
// title card (with counts and a button), the filter bar and the body. It uses the same `shell`
// width and gaps as the real pages so nothing jumps when the content arrives. `body` picks the
// part under the filters; 'detail' and 'form' bring their own title card.
import LoadingRegion from '@/components/ui/LoadingRegion.vue'
import SkeletonBlock from '@/components/ui/SkeletonBlock.vue'

import DetailSkeleton from './DetailSkeleton.vue'
import FormSkeleton from './FormSkeleton.vue'
import ListSkeleton from './ListSkeleton.vue'
import StripSkeleton from './StripSkeleton.vue'
import TableSkeleton from './TableSkeleton.vue'

defineProps({
  label: { type: String, default: 'Loading…' },
  strip: { type: Boolean, default: false },
  figures: { type: Number, default: 0 }, // counts shown beside the title (0 for none)
  filters: { type: Boolean, default: true },
  body: { type: String, default: 'cards' }, // cards, featured-cards, featured-rows, table, detail, form
  gap: { type: String, default: 'gap-8' },
})
</script>

<template>
  <LoadingRegion :label="label" class="shell flex flex-col py-6" :class="gap">
    <StripSkeleton v-if="strip" />

    <template v-if="body === 'detail'"><DetailSkeleton /></template>
    <template v-else-if="body === 'form'"><FormSkeleton /></template>
    <template v-else>
      <div class="card flex flex-wrap items-end justify-between gap-5 p-5 sm:p-8">
        <div class="flex min-w-0 flex-1 flex-col gap-3">
          <SkeletonBlock class="h-10 w-64 max-w-full" />
          <SkeletonBlock class="h-4 w-96 max-w-full" />
        </div>
        <div class="flex flex-wrap items-center gap-6">
          <div v-for="n in figures" :key="n" class="flex flex-col gap-2">
            <SkeletonBlock class="h-3 w-14" />
            <SkeletonBlock class="h-7 w-10" />
          </div>
          <SkeletonBlock class="h-12 w-40" />
        </div>
      </div>

      <div v-if="filters" class="flex flex-wrap items-center gap-4">
        <SkeletonBlock class="h-10 w-72" />
        <SkeletonBlock class="h-10 min-w-0 flex-1 basis-60" />
        <SkeletonBlock class="h-10 w-48" />
      </div>

      <TableSkeleton v-if="body === 'table'" />
      <ListSkeleton v-else-if="body === 'featured-rows'" featured rows :count="4" />
      <ListSkeleton v-else-if="body === 'featured-cards'" featured :count="6" />
      <ListSkeleton v-else :count="6" />
    </template>
  </LoadingRegion>
</template>
