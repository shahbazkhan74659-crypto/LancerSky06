<script setup>
import BaseIcon from './BaseIcon.vue'

defineProps({
  tone: { type: String, default: 'neutral' },
  solid: Boolean,
  dot: Boolean,
  icon: { type: String, default: '' },
})

const OUTLINE = {
  neutral: 'border-line bg-raised text-muted',
  primary: 'border-primary/60 bg-primary/10 text-link',
  accent: 'border-accent-ink/60 bg-accent/10 text-accent-ink',
  success: 'border-success/60 bg-success/10 text-success',
  danger: 'border-danger/60 bg-danger/10 text-danger',
  violet: 'border-violet/60 bg-violet/10 text-violet',
  teal: 'border-teal/60 bg-teal/10 text-teal',
}
const SOLID = {
  neutral: 'border-line bg-highest text-ink',
  primary: 'border-line bg-primary text-on-primary',
  accent: 'border-line bg-accent text-on-accent',
  success: 'border-line bg-success-fill text-on-success-fill',
  danger: 'border-line bg-danger-fill text-on-danger-fill',
  violet: 'border-line bg-violet text-canvas',
  teal: 'border-line bg-teal text-canvas',
}
</script>

<template>
  <span
    class="t-micro inline-flex max-w-full items-center gap-1.5 border px-2 py-0.5"
    :class="(solid ? SOLID : OUTLINE)[tone]"
  >
    <span v-if="dot" class="size-2 shrink-0 bg-current" aria-hidden="true" />
    <BaseIcon v-if="icon" :name="icon" :size="14" />
    <slot />
  </span>
</template>
