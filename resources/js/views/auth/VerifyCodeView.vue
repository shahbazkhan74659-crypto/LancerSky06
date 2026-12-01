<script setup>
import { PinInputInput, PinInputRoot } from 'reka-ui'
import { computed, ref } from 'vue'

import AuthHeading from '@/components/auth/AuthHeading.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import { useAuthScreen } from '@/composables/useAuthScreen'
import { useCountdown } from '@/composables/useCountdown'
import { LIMITS } from '@/data/constants'
import { errorText, useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
const { go } = useAuthScreen()

const digits = ref([])
const error = ref('')
const sent = ref(false)
const loading = ref(false)
const resending = ref(false)
const code = computed(() => digits.value.join(''))

const { seconds: resendIn, clock } = useCountdown(() => auth.reset?.resendAt)
const { seconds: expiresIn, clock: expiryClock } = useCountdown(() => auth.reset?.expiresAt)

async function verify() {
  if (loading.value) return
  sent.value = false
  if (code.value.length < LIMITS.otpLength) {
    error.value = `Enter all ${LIMITS.otpLength} digits.`
    return
  }
  loading.value = true
  const result = await auth.verifyCode(code.value)
  loading.value = false
  if (!result.ok) {
    error.value = errorText(result.error)
    return
  }
  go('verified')
}

async function resend() {
  if (resending.value) return
  resending.value = true
  error.value = ''
  sent.value = false
  const result = await auth.requestCode(auth.reset.email)
  resending.value = false
  if (!result.ok) {
    error.value = errorText(result.error)
    return
  }
  digits.value = []
  sent.value = true
}

function onInput() {
  error.value = ''
  sent.value = false
}
</script>

<template>
  <div class="flex flex-col gap-5 lg:gap-3">
    <div>
      <AuthHeading title="Check your email" step="Step 2 of 3" back>
        We sent a 6-digit code to
        <strong class="break-all text-ink">{{ auth.reset?.email }}</strong>.
      </AuthHeading>
      <button
        type="button"
        class="t-micro mt-2 inline-block py-1 text-link underline"
        @click="go('forgot-password')"
      >
        Use a different email
      </button>
    </div>

    <form class="flex flex-col gap-4 lg:gap-3" @submit.prevent="verify">
      <fieldset>
        <legend class="t-label mb-2">Verification code</legend>
        <PinInputRoot
          v-model="digits"
          class="grid max-w-sm grid-cols-6 gap-2"
          type="number"
          otp
          placeholder=""
          @update:model-value="onInput"
          @complete="verify"
        >
          <PinInputInput
            v-for="(_, index) in LIMITS.otpLength"
            :key="index"
            :index="index"
            class="control h-14! px-0! text-center text-xl! lg:h-12!"
            :class="error && 'border-danger! text-danger'"
            :aria-label="`Digit ${index + 1} of ${LIMITS.otpLength}`"
            :autofocus="index === 0"
          />
        </PinInputRoot>
      </fieldset>

      <p v-if="error" class="t-micro flex items-center gap-1.5 text-danger" role="alert">
        <BaseIcon name="error" :size="14" /> {{ error }}
      </p>
      <p v-else-if="sent" class="t-micro flex items-center gap-1.5 text-success" role="status">
        <BaseIcon name="check_circle" :size="14" /> A new code has been sent.
      </p>
      <p v-else class="t-micro flex items-center gap-1.5 text-muted">
        <span class="size-2.5 bg-accent" aria-hidden="true" />
        {{
          expiresIn ? `Code expires in ${expiryClock}` : 'This code has expired. Request a new one.'
        }}
      </p>

      <BaseButton type="submit" variant="primary" size="lg" block :loading="loading">
        {{ loading ? 'Verifying…' : 'Verify' }}
      </BaseButton>

      <p class="text-sm text-muted">
        Didn’t get it?
        <strong v-if="resendIn" class="text-ink">Resend code in {{ clock }}</strong>
        <button v-else type="button" class="t-label text-link underline" @click="resend">
          Resend code
        </button>
      </p>
    </form>
  </div>
</template>
