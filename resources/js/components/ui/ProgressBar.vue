<script setup>
defineProps({
  value: { type: Number, required: true },
  label: { type: String, required: true },
  tone: { type: String, default: 'primary' },
})
const TONES = { primary: 'bg-primary', accent: 'bg-accent', success: 'bg-success' }
</script>

<template>
  <div
    class="h-2.5 w-full border border-line bg-well"
    role="progressbar"
    :aria-label="label"
    :aria-valuenow="value"
    aria-valuemin="0"
    aria-valuemax="100"
  >
    <div class="h-full" :class="TONES[tone]" :style="{ width: `${value}%` }" />
  </div>
</template>
