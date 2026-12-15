<script setup>
// The thin context bar (PageStrip) that sits above many pages.
import SkeletonBlock from '@/components/ui/SkeletonBlock.vue'
</script>

<template>
  <div class="flex items-center justify-between gap-4 border-2 border-line bg-surface px-3 py-2.5">
    <SkeletonBlock class="h-3 w-56 max-w-[55%]" />
    <SkeletonBlock class="h-3 w-24" />
  </div>
</template>
