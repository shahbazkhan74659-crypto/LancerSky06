<script setup>
// Up to three large figures, each with a label and a short note.
defineProps({ items: { type: Array, required: true } })
</script>

<template>
  <ul class="grid gap-5 md:grid-cols-[repeat(auto-fit,minmax(14rem,1fr))]">
    <li v-for="item in items" :key="item.id" class="card flex flex-col gap-2 p-5">
      <p class="t-label text-muted">{{ item.label }}</p>
      <p class="font-display text-5xl leading-none font-bold break-words text-primary">
        {{ item.value }}
      </p>
      <p v-if="item.note" class="border-t-2 border-line pt-2 text-sm text-muted">{{ item.note }}</p>
    </li>
  </ul>
</template>
