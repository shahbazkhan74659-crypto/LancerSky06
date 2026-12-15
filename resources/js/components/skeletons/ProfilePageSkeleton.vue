<script setup>
// The profile, top to bottom: the strip, the identity card with its stat tiles, the bio, the
// experiences and the bottom bar.
import LoadingRegion from '@/components/ui/LoadingRegion.vue'
import SkeletonBlock from '@/components/ui/SkeletonBlock.vue'

import SkeletonLines from './SkeletonLines.vue'
import StripSkeleton from './StripSkeleton.vue'
</script>

<template>
  <LoadingRegion label="Loading your profile…" class="shell flex flex-col gap-6 py-6">
    <StripSkeleton />

    <div class="card">
      <div class="flex flex-wrap items-start justify-between gap-6 border-b-2 border-line p-5 sm:p-6">
        <SkeletonBlock class="size-40" />
        <div class="flex w-full min-w-64 flex-col gap-3 sm:w-auto">
          <SkeletonBlock class="h-7 w-40 self-end" />
          <SkeletonBlock class="h-11 w-full" />
          <SkeletonBlock class="h-11 w-full" />
        </div>
      </div>
      <div class="grid lg:grid-cols-12">
        <div class="flex min-w-0 flex-col gap-4 border-line p-5 sm:p-6 lg:col-span-8 lg:border-r-2">
          <SkeletonBlock class="h-10 w-72 max-w-full" />
          <SkeletonBlock class="h-5 w-1/2" />
          <SkeletonBlock class="h-4 w-2/3" />
        </div>
        <div class="grid grid-cols-2 gap-4 p-5 sm:p-6 lg:col-span-4">
          <div v-for="n in 4" :key="n" class="flex flex-col gap-2">
            <SkeletonBlock class="h-3 w-16" />
            <SkeletonBlock class="h-8 w-12" />
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-head"><SkeletonBlock class="h-6 w-24" /></div>
      <div class="p-5"><SkeletonLines :count="4" /></div>
    </div>

    <div class="card">
      <div class="card-head"><SkeletonBlock class="h-6 w-32" /></div>
      <div v-for="n in 3" :key="n" class="flex flex-col gap-2 border-b border-line px-5 py-5">
        <SkeletonBlock class="h-4 w-1/2" />
        <SkeletonBlock class="h-3 w-1/3" />
        <SkeletonBlock class="h-3 w-full" />
      </div>
    </div>

    <SkeletonBlock class="h-16 w-full" />
  </LoadingRegion>
</template>
