<script setup>
// A link to a page of the app. While that page is not built there is no `to`, and
// this is a button that looks the same and does nothing.
import { RouterLink } from 'vue-router'

defineProps({ to: { type: [String, Object], default: null } })
</script>

<template>
  <RouterLink v-if="to" :to="to"><slot /></RouterLink>
  <button v-else type="button"><slot /></button>
</template>
