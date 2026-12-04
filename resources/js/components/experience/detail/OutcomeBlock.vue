<script setup>
// What the client got out of the work, on the brand blue panel.
import BaseIcon from '@/components/ui/BaseIcon.vue'

defineProps({ text: { type: String, required: true } })
</script>

<template>
  <section
    class="flex flex-wrap items-center justify-between gap-4 border-2 border-line bg-plinth p-6 text-plinth-ink shadow-card"
    aria-label="Client outcome"
  >
    <div class="min-w-0 flex-1">
      <h2 class="t-label text-plinth-accent">Client outcome</h2>
      <p class="t-h2 mt-2 break-words normal-case!">{{ text }}</p>
    </div>
    <BaseIcon name="trending_up" :size="48" class="text-plinth-accent" />
  </section>
</template>
