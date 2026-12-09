<script setup>
// The link at the left of a page's top strip: it names the page the owner came from and goes
// back to it. A page opened directly links to `fallback` ({ to, label }) instead.
import { RouterLink } from 'vue-router'

import BaseIcon from '@/components/ui/BaseIcon.vue'
import { useGoBack } from '@/composables/useGoBack'

const props = defineProps({ fallback: { type: Object, required: true } })
const { previous, target, label, goBack } = useGoBack(props.fallback)

// With a previous page this is a real "back" (the page reopens where it was left).
function onClick(event) {
  if (!previous.value) return
  event.preventDefault()
  goBack()
}
</script>

<template>
  <RouterLink
    :to="target.fullPath"
    class="flex items-center gap-1 py-1 hover:text-link"
    @click="onClick"
    ><BaseIcon name="arrow_back" :size="15" /> {{ label }}</RouterLink
  >
</template>
