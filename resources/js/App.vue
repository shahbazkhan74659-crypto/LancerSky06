<script setup>
import { ConfigProvider } from 'reka-ui'
import { onBeforeUnmount, watch } from 'vue'
import { RouterView, useRoute, useRouter } from 'vue-router'

import ToastHost from '@/components/ui/ToastHost.vue'
import { useToast } from '@/composables/useToast'
import { useAuthStore } from '@/stores/auth'
import { useProfileStore } from '@/stores/profile'
import { onStorageError } from '@/utils/storage'

const auth = useAuthStore()
const profile = useProfileStore()
const route = useRoute()
const router = useRouter()
const toast = useToast()

onBeforeUnmount(
  onStorageError(() =>
    toast.error('Browser storage is full or blocked. Changes may not be saved.'),
  ),
)

// The name and photo in the header come from the profile, so load it whenever someone is
// signed in (after signing in, and after a page refresh).
watch(
  () => auth.isSignedIn,
  (signedIn) => {
    if (signedIn) profile.load()
  },
  { immediate: true },
)

// Leaving the session (sign out) always returns to the sign-in screen.
watch(
  () => auth.isSignedIn,
  (signedIn) => {
    if (!signedIn && route.name !== 'login') router.replace({ name: 'login' })
  },
)
</script>

<template>
  <ConfigProvider dir="ltr" locale="en-IN">
    <RouterView />
    <ToastHost />
  </ConfigProvider>
</template>
