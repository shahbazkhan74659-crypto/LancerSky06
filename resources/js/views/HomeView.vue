<script setup>
// A placeholder until the real Home page is built.
import { ref } from 'vue'

import BrandMark from '@/components/shell/BrandMark.vue'
import ThemeToggle from '@/components/shell/ThemeToggle.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import { useToast } from '@/composables/useToast'
import { errorText, useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
const toast = useToast()
const loading = ref(false)

async function signOut() {
  loading.value = true
  const result = await auth.signOut()
  loading.value = false
  if (!result.ok) toast.error(errorText(result.error))
}
</script>

<template>
  <div class="flex min-h-dvh flex-col items-center gap-4 p-3 sm:p-6">
    <div class="flex w-full justify-end">
      <ThemeToggle />
    </div>
    <main class="flex w-full flex-1 items-center justify-center">
      <div class="card flex w-full max-w-md flex-col items-start gap-5 p-5 sm:p-8">
        <BrandMark large />
        <h1 class="t-h1 text-2xl!">Home</h1>
        <p class="text-muted">
          Signed in as <strong class="break-all text-ink">{{ auth.user?.email }}</strong
          >.
        </p>
        <BaseButton variant="primary" size="lg" icon="logout" :loading="loading" @click="signOut">
          Sign out
        </BaseButton>
      </div>
    </main>
  </div>
</template>
