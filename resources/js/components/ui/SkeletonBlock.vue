<script setup>
// One grey placeholder block. Pages build their loading shape out of these (see the *Skeleton
// components next to each feature). Sizes are Tailwind classes, passed as `class`.
defineProps({
  // 'none' (square, like the rest of the app), 'full' for avatars and dots.
  round: { type: String, default: 'none' },
})
</script>

<template>
  <span
    aria-hidden="true"
    class="skeleton block"
    :class="round === 'full' ? 'rounded-full' : ''"
  />
</template>
