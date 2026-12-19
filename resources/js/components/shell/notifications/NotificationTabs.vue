<script setup>
// The bottom switch of the panel: New (with its count) and Marked Read, 50 / 50.
defineProps({
  tab: { type: String, required: true },
  unread: { type: Number, default: 0 },
})
defineEmits(['select'])
</script>

<template>
  <div class="grid shrink-0 grid-cols-2 border-t-2 border-line bg-surface" role="tablist" aria-label="Notification state">
    <button
      type="button"
      role="tab"
      :aria-selected="tab === 'new'"
      class="t-micro flex h-9 items-center justify-center gap-1.5 px-2 focus-visible:outline-2 focus-visible:-outline-offset-4 focus-visible:outline-ink"
      :class="tab === 'new' ? 'bg-accent text-on-accent' : 'text-muted hover:bg-raised hover:text-ink'"
      @click="$emit('select', 'new')"
    >
      New
      <span
        v-if="unread"
        class="border-[1.5px] border-current px-1.5 py-px text-[10px] leading-[1.2]"
        >{{ unread }}</span
      >
    </button>
    <button
      type="button"
      role="tab"
      :aria-selected="tab === 'read'"
      class="t-micro flex h-9 items-center justify-center border-l-2 border-line px-2 focus-visible:outline-2 focus-visible:-outline-offset-4 focus-visible:outline-ink"
      :class="tab === 'read' ? 'bg-accent text-on-accent' : 'text-muted hover:bg-raised hover:text-ink'"
      @click="$emit('select', 'read')"
    >
      Marked Read
    </button>
  </div>
</template>
