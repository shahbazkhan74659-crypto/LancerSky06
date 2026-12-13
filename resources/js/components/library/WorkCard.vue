<script setup>
// One work in the Library. In the grid every card is the same size; in the Featured row
// (`fill`) the picture takes whatever height is left. The title's link is stretched over the
// card, so a click anywhere opens the work; the menu sits above it.
import { RouterLink } from 'vue-router'

import WorkMedia from '@/components/library/WorkMedia.vue'
import WorkMenu from '@/components/library/WorkMenu.vue'
import BaseChip from '@/components/ui/BaseChip.vue'
import { WORK_TYPES } from '@/data/constants'

defineProps({
  work: { type: Object, required: true },
  featured: Boolean,
  fill: Boolean,
  mediaClass: { type: String, default: 'aspect-[16/10]' },
})
const emit = defineEmits(['feature', 'delete'])
</script>

<template>
  <article
    class="card group relative flex flex-col transition-transform hover:-translate-y-1"
    :class="fill ? 'flex-1' : 'h-full'"
  >
    <div class="relative flex flex-col border-b-2 border-line" :class="fill && 'flex-1'">
      <WorkMedia :work="work" :class="mediaClass" />
    </div>

    <div class="flex flex-col gap-2 p-4">
      <div class="flex items-start justify-between gap-2">
        <div class="min-w-0">
          <h3 class="t-h3 truncate" :title="work.title">
            <RouterLink
              :to="{ name: 'work', params: { id: work.id } }"
              class="after:absolute after:inset-0 group-hover:text-link"
              >{{ work.title }}</RouterLink
            >
          </h3>
          <p class="flex gap-1 text-sm text-muted">
            <span class="truncate" :title="work.tagline">{{ work.tagline }}</span>
            <span class="shrink-0">· {{ work.date.slice(0, 4) }}</span>
          </p>
        </div>
        <!-- The menu has no element of its own to take a class, so this lifts it above the link. -->
        <div class="relative z-10 shrink-0">
          <WorkMenu
            :work="work"
            :featured="featured"
            @feature="emit('feature')"
            @delete="emit('delete')"
          />
        </div>
      </div>
      <p class="flex flex-wrap gap-2">
        <BaseChip>{{ WORK_TYPES[work.type] }}</BaseChip>
        <BaseChip v-if="work.scope === 'personal'" tone="accent" solid>Personal</BaseChip>
        <BaseChip v-else tone="primary">Client</BaseChip>
      </p>
    </div>
  </article>
</template>
