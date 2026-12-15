<script setup>
// A few lines of placeholder text; the last one is shorter, like a real paragraph.
import SkeletonBlock from '@/components/ui/SkeletonBlock.vue'

defineProps({ count: { type: Number, default: 3 } })
</script>

<template>
  <div class="flex flex-col gap-2">
    <SkeletonBlock
      v-for="n in count"
      :key="n"
      class="h-3.5"
      :class="n === count && count > 1 ? 'w-3/5' : 'w-full'"
    />
  </div>
</template>
