<script setup>
// A titled card of the experience detail page. `meta` is the small note on the right.
defineProps({
  title: { type: String, required: true },
  meta: { type: String, default: '' },
})
</script>

<template>
  <section class="card flex flex-col" :aria-label="title">
    <div class="card-head">
      <h2 class="t-h3 uppercase">{{ title }}</h2>
      <span v-if="meta" class="t-micro text-muted">{{ meta }}</span>
    </div>
    <div class="flex flex-1 flex-col gap-4 p-5">
      <slot />
    </div>
  </section>
</template>
