<script setup>
// The loading shape of an add/edit page: a title card, then numbered section cards of fields.
import LoadingRegion from '@/components/ui/LoadingRegion.vue'
import SkeletonBlock from '@/components/ui/SkeletonBlock.vue'

defineProps({
  label: { type: String, default: 'Loading…' },
  sections: { type: Number, default: 3 },
})
</script>

<template>
  <LoadingRegion :label="label" class="flex flex-col gap-6">
    <div class="card flex flex-col gap-3 p-6">
      <SkeletonBlock class="h-8 w-1/3" />
      <SkeletonBlock class="h-3.5 w-1/2" />
    </div>
    <div v-for="n in sections" :key="n" class="card flex flex-col gap-4 p-6">
      <SkeletonBlock class="h-5 w-40" />
      <div class="grid gap-4 sm:grid-cols-2">
        <div v-for="m in 4" :key="m" class="flex flex-col gap-2">
          <SkeletonBlock class="h-3 w-24" />
          <SkeletonBlock class="h-10 w-full" />
        </div>
      </div>
    </div>
  </LoadingRegion>
</template>
