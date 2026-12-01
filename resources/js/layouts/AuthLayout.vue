<script setup>
import { computed, onMounted, ref } from 'vue'

import ResetPlinth from '@/components/auth/ResetPlinth.vue'
import SignInPlinth from '@/components/auth/SignInPlinth.vue'
import ThemeToggle from '@/components/shell/ThemeToggle.vue'
import { useAuthScreen } from '@/composables/useAuthScreen'
import { useFitScale } from '@/composables/useFitScale'
import ForgotPasswordView from '@/views/auth/ForgotPasswordView.vue'
import NewPasswordView from '@/views/auth/NewPasswordView.vue'
import SignInView from '@/views/auth/SignInView.vue'
import VerifiedView from '@/views/auth/VerifiedView.vue'
import VerifyCodeView from '@/views/auth/VerifyCodeView.vue'

const VIEWS = {
  'sign-in': SignInView,
  'forgot-password': ForgotPasswordView,
  'verify-code': VerifyCodeView,
  verified: VerifiedView,
  'new-password': NewPasswordView,
}

const { screen, go } = useAuthScreen()
const isSignIn = computed(() => screen.value === 'sign-in')

// Desktop: the card stays on screen whole; it shrinks if the window is too small.
const stage = ref(null)
const card = ref(null)
const scale = useFitScale(stage, card)
const cardStyle = computed(() =>
  scale.value < 1 ? { transform: `scale(${scale.value})` } : undefined,
)

// A remembered screen may no longer be allowed; this also sets the page title.
onMounted(() => go(screen.value))
</script>

<template>
  <div
    data-auth-screen
    class="flex min-h-dvh flex-col items-center gap-4 p-3 sm:p-6 lg:relative lg:h-dvh lg:min-h-0 lg:overflow-clip lg:p-0"
  >
    <div class="flex w-full justify-end lg:absolute lg:top-3 lg:right-3 lg:z-10 lg:w-auto">
      <ThemeToggle />
    </div>
    <!--
      On desktop the card is one fixed size on every screen (so none looks
      wider than another) and sits in the exact centre of the window. Equal side
      gutters keep it clear of the theme switch without pushing it down.
    -->
    <div
      ref="stage"
      class="flex w-full flex-1 items-center justify-center lg:absolute lg:inset-x-22 lg:inset-y-3 lg:w-auto"
    >
      <div
        ref="card"
        class="w-full max-w-[1120px] border-2 border-line bg-well shadow-modal lg:flex lg:h-[680px] lg:w-[1120px] lg:max-w-none lg:shrink-0 lg:flex-col"
        :style="cardStyle"
      >
        <div
          class="flex flex-wrap items-center justify-between gap-2 border-b-2 border-line bg-raised px-4 py-2 lg:py-1.5"
        >
          <p class="t-micro flex items-center gap-2 text-muted">
            <span class="size-2.5 bg-accent" aria-hidden="true" />
            LancerSky // Secure entry
          </p>
          <p class="t-micro flex items-center gap-2 text-success">
            <span class="size-1.5 bg-success" aria-hidden="true" />
            Private workspace
          </p>
        </div>

        <div class="grid min-h-[620px] lg:min-h-0 lg:flex-1 lg:grid-cols-12">
          <main class="flex min-w-0 flex-col justify-between gap-8 p-5 sm:p-10 lg:col-span-5 lg:gap-4 lg:px-10 lg:py-6">
            <component :is="VIEWS[screen]" :key="screen" />
            <footer class="border-t-2 border-line pt-4 lg:pt-3">
              <p class="text-[13px] text-muted">
                By proceeding, you agree to our
                <span class="underline">Terms of Service</span>
                &amp;
                <span class="underline">Privacy Policy</span>.
              </p>
              <p class="t-micro mt-2 flex flex-wrap justify-between gap-2 text-subtle">
                <span>Silvassa / DNH</span>
                <span>Made in India</span>
              </p>
            </footer>
          </main>

          <aside
            class="relative overflow-hidden border-line bg-plinth text-plinth-ink max-lg:border-t-2 lg:col-span-7 lg:border-l-2"
          >
            <SignInPlinth v-if="isSignIn" />
            <ResetPlinth v-else />
          </aside>
        </div>

        <div
          class="flex flex-wrap items-center justify-between gap-2 border-t-2 border-line bg-raised px-4 py-2 lg:py-1.5"
        >
          <p class="t-micro text-muted">Private workspace · Secure session</p>
          <p class="t-micro text-success">Free to use</p>
        </div>
      </div>
    </div>
  </div>
</template>
