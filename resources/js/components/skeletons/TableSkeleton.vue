<script setup>
// The loading shape of the Clients register: a table of rows beside a side card.
import LoadingRegion from '@/components/ui/LoadingRegion.vue'
import SkeletonBlock from '@/components/ui/SkeletonBlock.vue'

import SkeletonLines from './SkeletonLines.vue'

defineProps({ label: { type: String, default: 'Loading…' } })
</script>

<template>
  <LoadingRegion :label="label" class="grid gap-6 lg:grid-cols-3">
    <div class="card lg:col-span-2">
      <div class="card-head"><SkeletonBlock class="h-4 w-40" /></div>
      <div v-for="n in 8" :key="n" class="flex items-center gap-4 border-b border-line px-4 py-4">
        <SkeletonBlock round="full" class="size-9 shrink-0" />
        <div class="flex flex-1 flex-col gap-2">
          <SkeletonBlock class="h-4 w-1/2" />
          <SkeletonBlock class="h-3 w-1/3" />
        </div>
        <SkeletonBlock class="h-6 w-20" />
      </div>
    </div>
    <div class="card flex flex-col gap-4 p-5">
      <SkeletonBlock class="h-6 w-2/3" />
      <SkeletonLines :count="5" />
      <SkeletonBlock class="h-10 w-full" />
    </div>
  </LoadingRegion>
</template>
