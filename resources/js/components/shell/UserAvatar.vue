<script setup>
import { computed } from 'vue'

import { useProfileStore } from '@/stores/profile'
import { initials } from '@/utils/format'

// By default the signed-in user's own profile; a page can pass its own name and photo.
const props = defineProps({
  size: { type: Number, default: 36 },
  name: { type: String, default: undefined },
  photo: { type: String, default: undefined },
})

const store = useProfileStore()
const shownName = computed(() => props.name ?? store.profile?.name ?? '')
const shownPhoto = computed(() => props.photo ?? store.profile?.photo ?? '')
</script>

<template>
  <img
    v-if="shownPhoto"
    :src="shownPhoto"
    alt=""
    class="shrink-0 border-2 border-line object-cover"
    :style="{ width: `${size}px`, height: `${size}px` }"
  />
  <span
    v-else
    class="flex shrink-0 items-center justify-center border-2 border-line bg-primary font-display font-bold text-on-primary"
    :style="{ width: `${size}px`, height: `${size}px`, fontSize: `${size * 0.38}px` }"
    aria-hidden="true"
    >{{ initials(shownName) }}</span
  >
</template>
