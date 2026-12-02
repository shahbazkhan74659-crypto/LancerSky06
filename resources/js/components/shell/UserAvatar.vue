<script setup>
import { sampleProfile } from '@/data/sample'
import { initials } from '@/utils/format'

// The header and menu show the sample profile; the Profile page passes the real name and photo.
defineProps({
  size: { type: Number, default: 36 },
  name: { type: String, default: sampleProfile.name },
  photo: { type: String, default: sampleProfile.photo },
})
</script>

<template>
  <img
    v-if="photo"
    :src="photo"
    alt=""
    class="shrink-0 border-2 border-line object-cover"
    :style="{ width: `${size}px`, height: `${size}px` }"
  />
  <span
    v-else
    class="flex shrink-0 items-center justify-center border-2 border-line bg-primary font-display font-bold text-on-primary"
    :style="{ width: `${size}px`, height: `${size}px`, fontSize: `${size * 0.38}px` }"
    aria-hidden="true"
    >{{ initials(name) }}</span
  >
</template>
