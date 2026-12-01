<script setup>
import { ref } from 'vue'
import AuthHeading from '@/components/auth/AuthHeading.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseField from '@/components/ui/BaseField.vue'
import { useAuthScreen } from '@/composables/useAuthScreen'
import { errorText, useAuthStore } from '@/stores/auth'
import * as rules from '@/utils/validators'

const auth = useAuthStore()
const { go } = useAuthScreen()

const email = ref(auth.reset?.email ?? '')
const error = ref('')
const loading = ref(false)

async function submit() {
  if (loading.value) return
  error.value = rules.email(email.value)
  if (error.value) return
  loading.value = true
  const result = await auth.requestCode(email.value)
  loading.value = false
  // "cooldown": a code was sent moments ago, so go and enter it.
  if (!result.ok && !result.error.cooldown) {
    error.value = errorText(result.error)
    return
  }
  go('verify-code')
}
</script>

<template>
  <div class="flex flex-col gap-5 lg:gap-3">
    <AuthHeading title="Forgot password?" step="Step 1 of 3" back>
      Enter your account email and we’ll send you a verification code.
    </AuthHeading>

    <form class="flex flex-col gap-4 lg:gap-3" novalidate @submit.prevent="submit">
      <BaseField
        v-model="email"
        label="Email address"
        type="email"
        icon="mail"
        placeholder="name@company.com"
        autocomplete="email"
        required
        :error="error"
      />
      <BaseButton
        type="submit"
        variant="primary"
        size="lg"
        icon="lock_reset"
        block
        :loading="loading"
      >
        {{ loading ? 'Sending…' : 'Send verification code' }}
      </BaseButton>
    </form>
  </div>
</template>
