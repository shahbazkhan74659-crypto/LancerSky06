<script setup>
import { ConfigProvider } from 'reka-ui'
import { onBeforeUnmount, watch } from 'vue'
import { RouterView, useRoute, useRouter } from 'vue-router'

import ToastHost from '@/components/ui/ToastHost.vue'
import { useToast } from '@/composables/useToast'
import { useAuthStore } from '@/stores/auth'
import { onStorageError } from '@/utils/storage'

const auth = useAuthStore()
const route = useRoute()
const router = useRouter()
const toast = useToast()

onBeforeUnmount(
  onStorageError(() =>
    toast.error('Browser storage is full or blocked. Changes may not be saved.'),
  ),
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
