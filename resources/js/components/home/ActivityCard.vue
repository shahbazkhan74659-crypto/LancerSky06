<script setup>
// Anonymous reactions to published work: only counts and "someone liked" lines,
// because nobody can create an account. Sample data for now.
import BaseIcon from '@/components/ui/BaseIcon.vue'

defineProps({
  activity: { type: Object, required: true },
})

const COUNTS = [
  { key: 'likes', label: 'Likes' },
  { key: 'comments', label: 'Comments' },
  { key: 'shares', label: 'Shares' },
]
</script>

<template>
  <div class="card flex flex-col">
    <div class="card-head">
      <div>
        <p class="t-micro text-link">This week</p>
        <h2 class="t-h2">Activity</h2>
      </div>
    </div>

    <dl class="grid grid-cols-3 divide-x-2 divide-line border-b-2 border-line bg-raised">
      <div v-for="item in COUNTS" :key="item.key" class="px-2 py-2 text-center">
        <dd class="font-display text-xl leading-none font-bold text-accent-ink">{{ activity.counts[item.key] }}</dd>
        <dt class="t-micro text-muted">{{ item.label }}</dt>
      </div>
    </dl>

    <div class="relative min-h-[12rem] flex-1">
      <p v-if="!activity.likes.length" class="t-micro absolute inset-0 flex items-center justify-center text-subtle">
        No activity yet
      </p>
      <ul v-else class="scroll-area absolute inset-0" tabindex="0" role="region" aria-label="New likes">
        <li
          v-for="like in activity.likes"
          :key="like.id"
          class="flex items-start gap-2 border-b-2 border-line px-4 py-3 last:border-b-0"
        >
          <BaseIcon name="star" :size="16" class="mt-0.5 shrink-0 text-accent-ink" />
          <p class="min-w-0 flex-1 text-[13px]">
            {{ like.count }} new {{ like.count === 1 ? 'like' : 'likes' }} on
            <span class="font-semibold">{{ like.title }}</span>
          </p>
          <span class="t-micro shrink-0 text-muted">{{ like.ago }}</span>
        </li>
      </ul>
    </div>
  </div>
</template>
