<script setup>
// Wraps a page's skeleton so a screen reader still hears that something is loading (the old
// "Loading your …" line did that). The skeleton blocks themselves are hidden from it.
defineProps({
  label: { type: String, default: 'Loading…' },
})
</script>

<template>
  <div role="status" aria-busy="true">
    <span class="sr-only">{{ label }}</span>
    <slot />
  </div>
</template>
