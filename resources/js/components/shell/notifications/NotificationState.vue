<script setup>
// A centred message inside the panel: empty, error or offline, with an optional Try again.
import BaseIcon from '@/components/ui/BaseIcon.vue'

defineProps({
  icon: { type: String, required: true },
  // 'neutral', 'success' or 'danger'
  tone: { type: String, default: 'neutral' },
  title: { type: String, required: true },
  note: { type: String, default: '' },
  retry: { type: Boolean, default: false },
})
defineEmits(['retry'])
</script>

<template>
  <div class="flex min-h-[190px] flex-col items-center justify-center gap-2 px-4 py-9 text-center" role="status">
    <span
      class="mb-0.5 flex size-9 items-center justify-center border-2"
      :class="{
        'border-line bg-raised text-muted': tone === 'neutral',
        'border-success bg-raised text-success': tone === 'success',
        'border-danger bg-danger-wash text-danger': tone === 'danger',
      }"
    >
      <BaseIcon :name="icon" :size="18" />
    </span>
    <p class="text-[13px] font-bold text-ink">{{ title }}</p>
    <p v-if="note" class="text-xs text-muted">{{ note }}</p>
    <button
      v-if="retry"
      type="button"
      class="t-micro mt-1 border-2 border-line bg-surface px-3 py-1.5 text-ink shadow-[2px_2px_0_0_var(--shadow-accent)] hover:bg-raised focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink"
      @click="$emit('retry')"
    >
      Try again
    </button>
  </div>
</template>
