<script setup>
// A post's cover filling its box; without one, a flat block naming the category.
import { POST_SECTIONS } from '@/data/constants'

defineProps({ post: { type: Object, required: true } })
</script>

<template>
  <div class="relative overflow-hidden bg-raised">
    <img v-if="post.cover" :src="post.cover" alt="" class="absolute inset-0 size-full object-cover" />
    <p
      v-else
      class="t-h2 absolute inset-0 flex items-center justify-center bg-primary p-6 text-center text-on-primary"
    >
      {{ POST_SECTIONS[post.section] }}
    </p>
  </div>
</template>
