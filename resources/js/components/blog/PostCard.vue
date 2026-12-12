<script setup>
// One post in the Blog grid. The title's button is stretched over the card, so the whole card
// is the target: it opens the reading page; the pencil edits.
import { RouterLink } from 'vue-router'

import PostCover from '@/components/blog/PostCover.vue'
import BaseChip from '@/components/ui/BaseChip.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import PageLink from '@/components/ui/PageLink.vue'
import { POST_SECTIONS } from '@/data/constants'
import { formatDate } from '@/utils/dates'

defineProps({ post: { type: Object, required: true } })
</script>

<template>
  <article class="card group relative flex h-full flex-col transition-transform hover:-translate-y-1">
    <RouterLink
      :to="{ name: 'post-edit', params: { id: post.id } }"
      class="absolute top-3 right-3 z-10 flex size-9 items-center justify-center border-2 border-line bg-surface hover:bg-accent hover:text-on-accent"
    >
      <BaseIcon name="edit" :size="17" />
      <span class="sr-only">Edit {{ post.title }}</span>
    </RouterLink>
    <PostCover :post="post" class="aspect-video border-b-2 border-line" />

    <div class="flex flex-1 flex-col gap-2.5 p-5">
      <p class="flex items-center justify-between gap-2">
        <span class="t-micro text-muted">{{ POST_SECTIONS[post.section] }}</span>
        <BaseChip :tone="post.status === 'published' ? 'success' : 'accent'" solid>{{
          post.status
        }}</BaseChip>
      </p>
      <h3 class="t-h3">
        <PageLink
          :to="{ name: 'post', params: { id: post.id } }"
          class="line-clamp-2 text-left after:absolute after:inset-0 group-hover:text-link">{{
          post.title
        }}</PageLink>
      </h3>
      <p class="line-clamp-2 text-sm text-muted">{{ post.excerpt }}</p>
      <div
        class="mt-auto flex flex-wrap items-center justify-between gap-2 border-t-2 border-rule pt-3"
      >
        <span class="t-micro text-muted">{{ formatDate(post.date) }} · {{ post.minutes }} min</span>
        <span class="flex flex-wrap gap-1.5">
          <BaseChip v-for="tag in post.tags.slice(0, 2)" :key="tag">{{ tag }}</BaseChip>
        </span>
      </div>
    </div>
  </article>
</template>
