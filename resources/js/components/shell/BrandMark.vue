<script setup>
import BaseIcon from '@/components/ui/BaseIcon.vue'

// `plain` is the quieter mark for the header: a smaller tile with no border or shadow.
defineProps({ large: Boolean, plain: Boolean })
</script>

<template>
  <span class="inline-flex items-center gap-2.5">
    <span
      class="flex shrink-0 items-center justify-center bg-plinth text-plinth-ink"
      :class="[
        plain ? 'size-8' : 'border-2 border-line shadow-hard',
        !plain && (large ? 'size-12' : 'size-10'),
      ]"
    >
      <BaseIcon name="cloud" :size="plain ? 18 : large ? 26 : 22" />
    </span>
    <span
      class="font-display font-bold tracking-tight uppercase"
      :class="large ? 'text-2xl' : plain ? 'text-lg' : 'text-xl'"
      >Lancer<span class="text-link">Sky</span></span
    >
  </span>
</template>
