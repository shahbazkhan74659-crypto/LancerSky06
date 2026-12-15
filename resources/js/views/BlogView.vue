<script setup>
// The owner's archive of case studies and notes: the newest post that matches the filters is
// featured, the rest follow as cards. The posts come from the server (stores/posts.js).
import { computed, ref } from 'vue'
import { RouterLink } from 'vue-router'

import PageSkeleton from '@/components/skeletons/PageSkeleton.vue'
import PostCard from '@/components/blog/PostCard.vue'
import PostCover from '@/components/blog/PostCover.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseChip from '@/components/ui/BaseChip.vue'
import BaseField from '@/components/ui/BaseField.vue'
import EmptyState from '@/components/ui/EmptyState.vue'
import SegmentedControl from '@/components/ui/SegmentedControl.vue'
import { useFirstLoad } from '@/composables/useFirstLoad'
import { useKeptList } from '@/composables/useKeptList'
import { POST_SECTIONS } from '@/data/constants'
import { usePostsStore } from '@/stores/posts'
import { formatDate } from '@/utils/dates'

const store = usePostsStore()
// The first load of this page: nothing stored yet, so the whole page shows as a skeleton.
const loading = useFirstLoad(
  () => store.status,
  () => posts.value.length > 0,
)
store.load()
useKeptList(() => store.load())
const posts = computed(() => store.sorted)

const status = ref('all')
const search = ref('')
const tag = ref('') // '' is every tag

const countOf = (value) => posts.value.filter((post) => post.status === value).length
const options = computed(() => [
  { value: 'all', label: 'All', count: posts.value.length },
  { value: 'draft', label: 'Drafts', count: countOf('draft') },
  { value: 'published', label: 'Published', count: countOf('published') },
])

// The four most used tags.
const tags = computed(() => {
  const uses = new Map()
  posts.value.forEach((post) =>
    post.tags.forEach((name) => uses.set(name, (uses.get(name) ?? 0) + 1)),
  )
  return [...uses]
    .sort((a, b) => b[1] - a[1])
    .slice(0, 4)
    .map(([name]) => name)
})

const filtered = computed(() => {
  const term = search.value.trim().toLowerCase()
  return posts.value.filter(
    (post) =>
      (status.value === 'all' || post.status === status.value) &&
      (!tag.value || post.tags.includes(tag.value)) &&
      (!term ||
        `${post.title} ${post.excerpt} ${post.tags.join(' ')}`.toLowerCase().includes(term)),
  )
})
const featured = computed(() => filtered.value[0])
const rest = computed(() => filtered.value.slice(1))

function reset() {
  status.value = 'all'
  search.value = ''
  tag.value = ''
}
</script>

<template>
  <PageSkeleton
    v-if="loading"
    label="Loading your posts…"
    body="featured-cards"
  />
  <div v-else class="shell flex flex-col gap-8 py-6">
    <header class="card p-5 sm:p-8">
      <div class="flex flex-wrap items-end justify-between gap-5">
        <div class="min-w-0">
          <h1 class="t-display">Blog</h1>
          <p class="mt-2 text-muted">Case studies and field notes from client work.</p>
        </div>
        <BaseButton variant="primary" size="lg" icon="post_add" :to="{ name: 'post-new' }"
          >Write post</BaseButton
        >
      </div>

      <div
        v-if="posts.length"
        class="mt-6 flex flex-wrap items-center gap-4 border-t-2 border-line pt-6"
      >
        <SegmentedControl v-model="status" label="Post status" :options="options" />
        <BaseField
          v-model="search"
          class="min-w-0 flex-1 basis-60"
          label="Search posts"
          hide-label
          icon="search"
          type="search"
          placeholder="Search posts, tags or text"
        />
        <div class="flex flex-wrap gap-2" role="group" aria-label="Filter by tag">
          <button
            v-for="name in ['', ...tags]"
            :key="name"
            type="button"
            class="t-micro min-h-9 border-2 border-line px-3 hover:bg-raised aria-pressed:bg-accent aria-pressed:text-on-accent aria-pressed:shadow-hard"
            :aria-pressed="tag === name"
            @click="tag = name"
          >
            {{ name || 'All' }}
          </button>
        </div>
      </div>
    </header>

    <EmptyState
      v-if="store.status === 'error' && !posts.length"
      icon="cloud_off"
      eyebrow="Not loaded"
      title="Your posts could not be loaded"
      message="Check your connection and try again."
    >
      <BaseButton variant="primary" @click="store.load()">Try again</BaseButton>
    </EmptyState>


    <EmptyState
      v-else-if="!posts.length"
      icon="history_edu"
      title="No posts yet"
      message="Write your first case study or technical note."
    >
      <BaseButton variant="primary" icon="add_circle" :to="{ name: 'post-new' }"
        >Draft your first post</BaseButton
      >
    </EmptyState>

    <EmptyState
      v-else-if="!featured"
      icon="filter_alt_off"
      title="No matching posts"
      message="Try another search, status or tag."
    >
      <BaseButton variant="primary" @click="reset">Clear filters</BaseButton>
    </EmptyState>

    <template v-else>
      <article class="card grid lg:grid-cols-2" aria-label="Latest post">
        <PostCover
          :post="featured"
          class="aspect-video border-line max-lg:border-b-2 lg:aspect-auto lg:min-h-96 lg:border-r-2"
        />
        <div class="flex min-w-0 flex-col gap-4 p-5 sm:p-8">
          <p class="flex flex-wrap items-center gap-3">
            <BaseChip tone="accent" solid>Latest</BaseChip>
            <span class="t-label text-muted">{{ POST_SECTIONS[featured.section] }}</span>
            <BaseChip v-if="featured.status === 'draft'" tone="accent">Draft</BaseChip>
          </p>
          <h2 class="t-h1 line-clamp-3">
            <RouterLink :to="{ name: 'post', params: { id: featured.id } }" class="hover:text-link">{{
              featured.title
            }}</RouterLink>
          </h2>
          <p class="line-clamp-3 text-muted">{{ featured.excerpt }}</p>
          <p class="t-label text-muted">
            {{ formatDate(featured.date) }} · {{ featured.minutes }} min read
          </p>
          <p class="flex flex-wrap gap-2">
            <BaseChip v-for="name in featured.tags" :key="name">{{ name }}</BaseChip>
          </p>
          <div class="mt-auto flex flex-wrap gap-3 pt-2">
            <BaseButton
              variant="primary"
              icon-right="arrow_forward"
              :to="{ name: 'post', params: { id: featured.id } }"
              >Read full post</BaseButton
            >
            <BaseButton icon="edit_note" :to="{ name: 'post-edit', params: { id: featured.id } }"
              >Edit</BaseButton
            >
          </div>
        </div>
      </article>

      <section v-if="rest.length" class="flex flex-col gap-6" aria-labelledby="more-posts">
        <h2 id="more-posts" class="t-h2 border-b-2 border-line pb-3">
          More posts <span class="text-muted">({{ rest.length }})</span>
        </h2>
        <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
          <li v-for="post in rest" :key="post.id" class="min-w-0">
            <PostCard :post="post" />
          </li>
        </ul>
      </section>
    </template>
  </div>
</template>
