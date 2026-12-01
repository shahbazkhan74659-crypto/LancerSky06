<script setup>
import { computed, ref, watch } from 'vue'
import AuthHeading from '@/components/auth/AuthHeading.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import PasswordField from '@/components/ui/PasswordField.vue'
import { useAuthScreen } from '@/composables/useAuthScreen'
import { useToast } from '@/composables/useToast'
import { LIMITS } from '@/data/constants'
import { errorText, useAuthStore } from '@/stores/auth'
import * as rules from '@/utils/validators'

const auth = useAuthStore()
const { go } = useAuthScreen()
const toast = useToast()

const password = ref('')
const confirmation = ref('')
const errors = ref({})
const loading = ref(false)
const strength = computed(() => rules.passwordStrength(password.value))
const BAR = ['', 'bg-danger', 'bg-accent', 'bg-primary', 'bg-success']

watch([password, confirmation], () => (errors.value = {}))

async function submit() {
  if (loading.value) return
  errors.value = rules.collectErrors({
    password: rules.password(password.value),
    confirmation: password.value === confirmation.value ? '' : 'The two passwords do not match.',
  })
  if (Object.keys(errors.value).length) return
  loading.value = true
  const result = await auth.changePassword(password.value, confirmation.value)
  loading.value = false
  // Changing the password ends the reset flow and signs out.
  if (result.ok) {
    go('sign-in')
    toast.success('Password changed. Sign in with your new password.')
    return
  }
  const { status, fieldErrors } = result.error
  if (status === 422 && fieldErrors.password) {
    errors.value = { password: fieldErrors.password }
    return
  }
  toast.error(errorText(result.error))
  if (status === 403) go('forgot-password')
}
</script>

<template>
  <div class="flex flex-col gap-5 lg:gap-3">
    <AuthHeading title="Set a new password" step="Step 3 of 3" back>
      Use {{ LIMITS.passwordMin }} to {{ LIMITS.passwordMax }} characters.
    </AuthHeading>

    <form class="flex flex-col gap-4 lg:gap-3" novalidate @submit.prevent="submit">
      <div class="flex flex-col gap-2">
        <PasswordField
          v-model="password"
          label="New password"
          icon="lock"
          placeholder="Enter at least 10 characters"
          autocomplete="new-password"
          required
          counter
          :maxlength="LIMITS.passwordMax"
          :error="errors.password"
        />
        <div class="grid grid-cols-4 gap-1" aria-hidden="true">
          <span
            v-for="step in 4"
            :key="step"
            class="h-2 border border-line"
            :class="step <= strength.score ? BAR[strength.score] : 'bg-raised'"
          />
        </div>
        <p class="t-micro text-muted" role="status">Strength: {{ strength.label }}</p>
      </div>
      <PasswordField
        v-model="confirmation"
        label="Confirm password"
        icon="verified_user"
        placeholder="Re-enter password"
        autocomplete="new-password"
        required
        :maxlength="LIMITS.passwordMax"
        :error="errors.confirmation"
      />
      <BaseButton type="submit" variant="primary" size="lg" block :loading="loading">
        {{ loading ? 'Changing…' : 'Change password' }}
      </BaseButton>
    </form>
  </div>
</template>
