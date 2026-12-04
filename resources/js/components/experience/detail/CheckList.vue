<script setup>
// Delivered items: a ticked box, a title and an optional note. `columns` puts them side by side.
import BaseIcon from '@/components/ui/BaseIcon.vue'

defineProps({
  items: { type: Array, required: true },
  columns: Boolean,
})
</script>

<template>
  <ul class="grid gap-3" :class="columns && 'md:grid-cols-2'">
    <li v-for="item in items" :key="item.id" class="flex gap-3 border-2 border-line bg-well p-3">
      <BaseIcon name="check_box" :size="20" class="shrink-0 text-success" />
      <div class="min-w-0">
        <p class="t-h3 break-words">{{ item.title }}</p>
        <p v-if="item.note" class="text-sm break-words text-muted">{{ item.note }}</p>
      </div>
    </li>
  </ul>
</template>
