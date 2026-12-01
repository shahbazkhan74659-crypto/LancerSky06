<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'

import AuthHeading from '@/components/auth/AuthHeading.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import { useAuthScreen } from '@/composables/useAuthScreen'
import { useToast } from '@/composables/useToast'
import { errorText, useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
const router = useRouter()
const { go } = useAuthScreen()
const toast = useToast()
const loading = ref(false)

async function goHome() {
  if (loading.value) return
  loading.value = true
  const result = await auth.continueSession()
  loading.value = false
  if (result.ok) {
    router.replace({ name: 'home' })
    return
  }
  toast.error(errorText(result.error))
  if (result.error.status === 403) go('forgot-password')
}
</script>

<template>
  <div class="my-auto flex flex-col gap-6 lg:gap-4">
    <span
      class="flex size-20 lg:size-16 items-center justify-center border-2 border-line bg-success-fill text-on-success-fill shadow-modal"
    >
      <BaseIcon name="check" :size="46" />
    </span>
    <AuthHeading title="Verification successful" step="Step 3 of 3" back>
      Your email has been verified. You can go straight to your workspace or create a new password.
    </AuthHeading>
    <div class="grid gap-3 sm:grid-cols-2">
      <BaseButton variant="primary" size="lg" :loading="loading" @click="goHome">
        Go to Home
      </BaseButton>
      <BaseButton size="lg" @click="go('new-password')">Reset password</BaseButton>
    </div>
  </div>
</template>
