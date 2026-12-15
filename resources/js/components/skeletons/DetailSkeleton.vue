<script setup>
// The loading shape of a record's page: a title block, the main body and a side column.
import LoadingRegion from '@/components/ui/LoadingRegion.vue'
import SkeletonBlock from '@/components/ui/SkeletonBlock.vue'

import SkeletonLines from './SkeletonLines.vue'

defineProps({ label: { type: String, default: 'Loading…' } })
</script>

<template>
  <LoadingRegion :label="label" class="flex flex-col gap-6">
    <div class="card flex flex-col gap-4 p-6">
      <SkeletonBlock class="h-4 w-24" />
      <SkeletonBlock class="h-9 w-2/3" />
      <SkeletonLines :count="2" />
    </div>
    <div class="grid gap-6 lg:grid-cols-3">
      <div class="card flex flex-col gap-5 p-6 lg:col-span-2">
        <SkeletonBlock class="h-56 w-full" />
        <SkeletonLines :count="6" />
      </div>
      <div class="card flex flex-col gap-4 p-5">
        <SkeletonBlock class="h-5 w-1/2" />
        <SkeletonLines :count="4" />
        <SkeletonBlock class="h-10 w-full" />
      </div>
    </div>
  </LoadingRegion>
</template>
