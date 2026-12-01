<script setup>
import { sampleProfile as profile } from '@/data/sample'
import { initials } from '@/utils/format'

defineProps({ size: { type: Number, default: 36 } })
</script>

<template>
  <img
    v-if="profile.photo"
    :src="profile.photo"
    alt=""
    class="shrink-0 border-2 border-line object-cover"
    :style="{ width: `${size}px`, height: `${size}px` }"
  />
  <span
    v-else
    class="flex shrink-0 items-center justify-center border-2 border-line bg-primary font-display font-bold text-on-primary"
    :style="{ width: `${size}px`, height: `${size}px`, fontSize: `${size * 0.38}px` }"
    aria-hidden="true"
    >{{ initials(profile.name) }}</span
  >
</template>
