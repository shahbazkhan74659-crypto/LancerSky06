<script setup>
import { computed } from 'vue'
import { RouterLink } from 'vue-router'

import BaseIcon from './BaseIcon.vue'

const props = defineProps({
  variant: { type: String, default: 'neutral' },
  size: { type: String, default: 'md' },
  to: { type: [String, Object], default: null },
  href: { type: String, default: '' },
  type: { type: String, default: 'button' },
  icon: { type: String, default: '' },
  iconRight: { type: String, default: '' },
  block: Boolean,
  loading: Boolean,
  disabled: Boolean,
})

const VARIANTS = {
  primary: 'bg-primary text-on-primary border-line shadow-primary hover:brightness-110',
  accent: 'bg-accent text-on-accent border-line shadow-hard hover:brightness-105',
  neutral: 'bg-raised text-ink border-line shadow-hard hover:bg-highest',
  ghost: 'bg-transparent text-ink border-line hover:bg-raised',
  danger:
    'bg-transparent text-danger border-danger/70 hover:bg-danger-fill hover:text-on-danger-fill',
  dangerSolid: 'bg-danger-fill text-on-danger-fill border-line shadow-hard hover:brightness-110',
}
const SIZES = {
  sm: 'min-h-9 px-3 py-1 t-micro gap-1.5',
  md: 'min-h-11 px-4 py-2 t-label gap-2',
  lg: 'min-h-12 px-5 py-2.5 t-label text-sm! gap-2',
}

const tag = computed(() => (props.to ? RouterLink : props.href ? 'a' : 'button'))
const attrs = computed(() => {
  if (props.to) return { to: props.to }
  if (props.href) {
    const external = /^https?:/i.test(props.href)
    return {
      href: props.href,
      ...(external ? { target: '_blank', rel: 'noopener noreferrer' } : {}),
    }
  }
  return { type: props.type, disabled: props.disabled || props.loading }
})
</script>

<template>
  <component
    :is="tag"
    v-bind="attrs"
    class="press inline-flex items-center justify-center border-2 text-center whitespace-nowrap disabled:cursor-not-allowed disabled:opacity-55"
    :class="[VARIANTS[variant], SIZES[size], block && 'w-full']"
    :aria-busy="loading || undefined"
  >
    <BaseIcon v-if="loading" name="progress_activity" :size="18" class="animate-spin" />
    <BaseIcon v-else-if="icon" :name="icon" :size="size === 'sm' ? 15 : 18" />
    <slot />
    <BaseIcon v-if="iconRight" :name="iconRight" :size="size === 'sm' ? 15 : 18" />
  </component>
</template>
