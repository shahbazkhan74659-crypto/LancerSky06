<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'

import AuthHeading from '@/components/auth/AuthHeading.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseCheckbox from '@/components/ui/BaseCheckbox.vue'
import BaseField from '@/components/ui/BaseField.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import PasswordField from '@/components/ui/PasswordField.vue'
import { useAuthScreen } from '@/composables/useAuthScreen'
import { errorText, useAuthStore } from '@/stores/auth'
import * as rules from '@/utils/validators'

const auth = useAuthStore()
const router = useRouter()
const { go } = useAuthScreen()

const email = ref('')
const password = ref('')
const remember = ref(true)
const errors = ref({})
const failure = ref('')
const loading = ref(false)

async function submit() {
  if (loading.value) return
  failure.value = ''
  errors.value = rules.collectErrors({
    email: rules.email(email.value),
    password: rules.required(password.value, 'Password'),
  })
  if (Object.keys(errors.value).length) return

  loading.value = true
  const result = await auth.signIn({
    email: email.value,
    password: password.value,
    remember: remember.value,
  })
  loading.value = false

  if (!result.ok) {
    failure.value = errorText(result.error)
    return
  }
  router.replace({ name: 'home' })
}
</script>

<template>
  <div class="flex flex-col gap-5 lg:gap-3">
    <AuthHeading title="Welcome to LancerSky">Sign in with your email and password.</AuthHeading>

    <form class="flex flex-col gap-4 lg:gap-3" novalidate @submit.prevent="submit">
      <BaseField
        v-model="email"
        label="Email address"
        type="email"
        icon="mail"
        placeholder="you@example.com"
        autocomplete="username"
        required
        :error="errors.email"
      />
      <PasswordField
        v-model="password"
        label="Password"
        icon="lock"
        placeholder="Your password"
        autocomplete="current-password"
        required
        :error="errors.password"
      />
      <div class="flex flex-wrap items-center justify-between gap-2">
        <BaseCheckbox v-model="remember" label="Remember me" />
        <button
          type="button"
          class="t-label py-1 text-link hover:underline"
          @click="go('forgot-password')"
        >
          Forgot password?
        </button>
      </div>

      <div
        v-if="failure"
        class="flex items-start gap-2 border-2 border-danger bg-danger/10 p-3 text-danger"
        role="alert"
      >
        <BaseIcon name="lock" />
        <div>
          <p class="t-label">Sign-in failed</p>
          <p class="text-[13px]">{{ failure }}</p>
        </div>
      </div>

      <BaseButton
        type="submit"
        variant="primary"
        size="lg"
        icon-right="arrow_forward"
        block
        :loading="loading"
      >
        {{ loading ? 'Signing in…' : 'Sign in' }}
      </BaseButton>
    </form>
  </div>
</template>
