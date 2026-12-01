<script setup>
import BrandMark from '@/components/shell/BrandMark.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import { useAuthScreen } from '@/composables/useAuthScreen'

defineProps({
  title: { type: String, required: true },
  step: { type: String, default: '' },
  back: Boolean,
})

const { go } = useAuthScreen()
</script>

<template>
  <div>
    <div v-if="back || step" class="mb-6 flex items-center justify-between gap-3 lg:mb-3">
      <button
        v-if="back"
        type="button"
        @click="go('sign-in')"
        class="t-label flex items-center gap-1.5 py-1 text-muted hover:text-link"
      >
        <BaseIcon name="arrow_back" :size="18" /> Back to sign in
      </button>
      <span v-if="step" class="t-micro ml-auto border-2 border-line bg-raised px-2 py-1">{{
        step
      }}</span>
    </div>
    <BrandMark large />
    <h1 class="t-h1 mt-6 text-2xl! lg:mt-4">{{ title }}</h1>
    <p v-if="$slots.default" class="mt-2 text-muted">
      <slot />
    </p>
  </div>
</template>
