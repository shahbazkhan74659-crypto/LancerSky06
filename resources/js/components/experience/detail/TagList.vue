<script setup>
import BaseChip from '@/components/ui/BaseChip.vue'

defineProps({ tags: { type: Array, required: true } })
</script>

<template>
  <ul class="flex flex-wrap gap-2">
    <li v-for="tag in tags" :key="tag" class="max-w-full">
      <BaseChip>{{ tag }}</BaseChip>
    </li>
  </ul>
</template>
