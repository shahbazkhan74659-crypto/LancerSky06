<script setup>
import BaseIcon from '@/components/ui/BaseIcon.vue'

defineProps({ large: Boolean })
</script>

<template>
  <span class="inline-flex items-center gap-2.5">
    <span
      class="flex shrink-0 items-center justify-center border-2 border-line bg-plinth text-plinth-ink shadow-hard"
      :class="large ? 'size-12' : 'size-10'"
    >
      <BaseIcon name="cloud" :size="large ? 26 : 22" />
    </span>
    <span
      class="font-display font-bold tracking-tight uppercase"
      :class="large ? 'text-2xl' : 'text-xl'"
      >Lancer<span class="text-link">Sky</span></span
    >
  </span>
</template>
