<script setup>
// Home, top to bottom: the register bar, the three top cards, the lead totals, the pipeline and
// follow-ups, then the running projects and the daily tasks.
import LoadingRegion from '@/components/ui/LoadingRegion.vue'
import SkeletonBlock from '@/components/ui/SkeletonBlock.vue'

import SkeletonLines from './SkeletonLines.vue'
</script>

<template>
  <LoadingRegion label="Loading your home page…" class="shell flex flex-col gap-6 py-6">
    <SkeletonBlock class="h-12 w-full" />

    <div class="grid gap-6 lg:grid-cols-12">
      <div class="card flex flex-col gap-4 p-5 lg:col-span-3">
        <SkeletonBlock class="h-4 w-full" />
        <SkeletonBlock class="h-20 w-2/3" />
        <SkeletonBlock class="h-6 w-1/2" />
        <SkeletonBlock class="h-4 w-full" />
      </div>
      <div class="card flex flex-col gap-4 p-6 lg:col-span-6">
        <SkeletonBlock class="h-4 w-40" />
        <SkeletonBlock class="h-10 w-3/4" />
        <SkeletonLines :count="2" />
        <SkeletonBlock class="mt-auto h-4 w-full" />
      </div>
      <div class="card flex flex-col gap-4 p-5 lg:col-span-3">
        <SkeletonBlock class="h-4 w-1/2" />
        <div class="grid grid-cols-2 gap-3">
          <SkeletonBlock v-for="n in 4" :key="n" class="h-16 w-full" />
        </div>
        <SkeletonBlock class="h-4 w-full" />
      </div>
    </div>

    <div class="card grid divide-line max-md:divide-y-2 md:grid-cols-3 md:divide-x-2">
      <div v-for="n in 3" :key="n" class="flex items-center justify-between gap-4 p-5">
        <div class="flex flex-1 flex-col gap-2">
          <SkeletonBlock class="h-3 w-32" />
          <SkeletonBlock class="h-4 w-24" />
          <SkeletonBlock class="h-3 w-40" />
        </div>
        <SkeletonBlock class="h-12 w-16" />
      </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-12">
      <div class="card flex flex-col xl:col-span-8">
        <div class="card-head"><SkeletonBlock class="h-6 w-40" /><SkeletonBlock class="h-8 w-28" /></div>
        <div class="grid flex-1 grid-cols-4 gap-4 p-4">
          <div v-for="n in 4" :key="n" class="flex flex-col gap-3">
            <SkeletonBlock class="h-6 w-2/3" />
            <SkeletonBlock class="h-20 w-full" />
            <SkeletonBlock class="h-20 w-full" />
          </div>
        </div>
      </div>
      <div class="flex flex-col gap-4 xl:col-span-4">
        <SkeletonBlock class="h-8 w-1/2" />
        <div v-for="n in 3" :key="n" class="card flex flex-col gap-3 p-4">
          <SkeletonBlock class="h-3 w-40" />
          <SkeletonBlock class="h-5 w-2/3" />
          <SkeletonBlock class="h-3 w-full" />
        </div>
      </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
      <div class="card lg:col-span-8">
        <div class="card-head"><SkeletonBlock class="h-6 w-48" /></div>
        <div v-for="n in 4" :key="n" class="flex items-center gap-3 border-b border-line px-4 py-4">
          <SkeletonBlock class="size-10 shrink-0" />
          <div class="flex flex-1 flex-col gap-2">
            <SkeletonBlock class="h-4 w-1/2" />
            <SkeletonBlock class="h-3 w-1/3" />
          </div>
          <SkeletonBlock class="h-6 w-16" />
        </div>
      </div>
      <div class="card lg:col-span-4">
        <div class="card-head"><SkeletonBlock class="h-6 w-32" /></div>
        <div class="flex flex-col gap-3 p-4">
          <SkeletonBlock v-for="n in 5" :key="n" class="h-8 w-full" />
        </div>
      </div>
    </div>
  </LoadingRegion>
</template>
