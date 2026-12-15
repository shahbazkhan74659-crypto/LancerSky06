<script setup>
// The owner's portfolio: up to three featured works, then every other work as equal cards.
// While filtering or searching, the Featured row is hidden and the grid shows every match, so
// no work is ever on the page twice. The works come from the server (stores/library.js).
import { computed, ref, watch } from 'vue'

import PageSkeleton from '@/components/skeletons/PageSkeleton.vue'
import WorkCard from '@/components/library/WorkCard.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseField from '@/components/ui/BaseField.vue'
import ConfirmDialog from '@/components/ui/ConfirmDialog.vue'
import EmptyState from '@/components/ui/EmptyState.vue'
import SegmentedControl from '@/components/ui/SegmentedControl.vue'
import { useFirstLoad } from '@/composables/useFirstLoad'
import { useKeptList } from '@/composables/useKeptList'
import { useToast } from '@/composables/useToast'
import { useLibraryStore } from '@/stores/library'

const PAGE = 9
const TYPES = [
  { value: 'all', label: 'All' },
  { value: 'logo', label: 'Logos' },
  { value: 'thumbnail', label: 'Thumbnails' },
  { value: 'video', label: 'Videos' },
]
const SCOPES = [
  { value: 'all', label: 'All work' },
  { value: 'client', label: 'Client' },
  { value: 'personal', label: 'Personal' },
]
const SORTS = [
  { value: 'newest', label: 'Newest first' },
  { value: 'oldest', label: 'Oldest first' },
  { value: 'title', label: 'Title A to Z' },
]
const ORDER = {
  newest: (a, b) => b.date.localeCompare(a.date) || b.id - a.id,
  oldest: (a, b) => a.date.localeCompare(b.date) || a.id - b.id,
  title: (a, b) => a.title.localeCompare(b.title),
}

const store = useLibraryStore()
// The first load of this page: nothing stored yet, so the whole page shows as a skeleton.
const loading = useFirstLoad(
  () => store.status,
  () => store.items.length > 0,
)
store.load()
useKeptList(() => store.load())
const toast = useToast()

const type = ref('all')
const scope = ref('all')
const search = ref('')
const sort = ref('newest')
const shown = ref(PAGE)

watch([type, scope, search, sort], () => (shown.value = PAGE))

const figures = computed(() => [
  { label: 'Total', count: store.items.length },
  ...TYPES.slice(1).map(({ value, label }) => ({
    label,
    count: store.items.filter((work) => work.type === value).length,
  })),
])

const filtering = computed(
  () => type.value !== 'all' || scope.value !== 'all' || !!search.value.trim(),
)
const featured = computed(() => (filtering.value ? [] : store.featured))
const matches = computed(() => {
  const term = search.value.trim().toLowerCase()
  return store.items
    .filter(
      (work) =>
        (type.value === 'all' || work.type === type.value) &&
        (scope.value === 'all' || work.scope === scope.value) &&
        (!term || `${work.title} ${work.tagline}`.toLowerCase().includes(term)) &&
        (filtering.value || !work.featuredPosition),
    )
    .sort(ORDER[sort.value])
})
const visible = computed(() => matches.value.slice(0, shown.value))

function reset() {
  type.value = 'all'
  scope.value = 'all'
  search.value = ''
}

async function feature(work) {
  const result = await store.toggleFeatured(work.id)
  if (!result.ok) toast.error(result.error)
}

const doomed = ref(null)
const deleting = ref(false)
async function confirmDelete() {
  if (deleting.value) return
  deleting.value = true
  const result = await store.remove(doomed.value.id)
  deleting.value = false
  if (!result.ok) return toast.error(result.error)
  doomed.value = null
  toast.success('Work deleted')
}
</script>

<template>
  <PageSkeleton
    v-if="loading"
    label="Loading your works…"
    :figures="3" body="featured-cards"
  />
  <div v-else class="shell flex flex-col gap-8 py-6">
    <header class="card flex flex-wrap items-end justify-between gap-5 p-5 sm:p-8">
      <div class="min-w-0">
        <h1 class="t-display">Library</h1>
        <p class="mt-2 text-muted">Logos, thumbnails and videos I design and edit.</p>
      </div>
      <div class="flex flex-wrap items-center gap-x-8 gap-y-4">
        <dl class="flex flex-wrap gap-6">
          <div v-for="figure in figures" :key="figure.label" class="flex flex-col">
            <dt class="t-micro text-subtle">{{ figure.label }}</dt>
            <dd class="t-h2">{{ figure.count }}</dd>
          </div>
        </dl>
        <BaseButton variant="primary" size="lg" icon="add_circle" :to="{ name: 'work-new' }"
          >Add work</BaseButton
        >
      </div>
    </header>

    <div v-if="store.items.length" class="flex flex-wrap items-center gap-4">
      <SegmentedControl v-model="type" label="Type of work" :options="TYPES" />
      <SegmentedControl v-model="scope" label="Who it was for" :options="SCOPES" />
      <BaseField
        v-model="search"
        class="min-w-0 flex-1 basis-60"
        label="Search title or tagline"
        hide-label
        icon="search"
        type="search"
        placeholder="Search title or tagline"
      />
      <BaseField v-model="sort" class="w-48" as="select" label="Sort order" hide-label :options="SORTS" />
    </div>

    <EmptyState
      v-if="store.status === 'error' && !store.items.length"
      icon="cloud_off"
      eyebrow="Not loaded"
      title="Your works could not be loaded"
      message="Check your connection and try again."
    >
      <BaseButton variant="primary" @click="store.load()">Try again</BaseButton>
    </EmptyState>


    <EmptyState
      v-else-if="!store.items.length"
      icon="add_photo_alternate"
      title="No work yet"
      message="Your logos, thumbnails and videos will show here."
    >
      <BaseButton variant="primary" :to="{ name: 'work-new' }">Add your first work</BaseButton>
    </EmptyState>

    <template v-else>
      <section v-if="featured.length" class="flex flex-col gap-4" aria-labelledby="featured-work">
        <h2 id="featured-work" class="t-h2">Featured</h2>
        <div class="grid gap-6 lg:grid-cols-12">
          <div
            class="flex min-w-0 flex-col"
            :class="featured.length > 1 ? 'lg:col-span-8' : 'lg:col-span-12'"
          >
            <WorkCard
              :work="featured[0]"
              featured
              fill
              :media-class="featured.length > 1 ? 'aspect-video flex-1' : 'aspect-[21/9]'"
              @feature="feature(featured[0])"
              @delete="doomed = featured[0]"
            />
          </div>
          <div v-if="featured.length > 1" class="flex min-w-0 flex-col gap-6 lg:col-span-4">
            <WorkCard
              v-for="work in featured.slice(1)"
              :key="work.id"
              :work="work"
              featured
              fill
              media-class="min-h-36 flex-1"
              @feature="feature(work)"
              @delete="doomed = work"
            />
          </div>
        </div>
      </section>

      <EmptyState
        v-if="filtering && !matches.length"
        icon="filter_alt_off"
        title="No matching work"
        message="Try another search or filter."
      >
        <BaseButton variant="primary" @click="reset">Clear filters</BaseButton>
      </EmptyState>

      <section v-else-if="matches.length" class="flex flex-col gap-4" aria-labelledby="all-work">
        <div class="flex flex-wrap items-baseline justify-between gap-2">
          <h2 id="all-work" class="t-h2">{{ filtering ? 'Matching work' : 'All work' }}</h2>
          <p class="t-label text-subtle" role="status">
            Showing {{ visible.length }} of {{ matches.length }}
          </p>
        </div>
        <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
          <li v-for="work in visible" :key="work.id" class="min-w-0">
            <WorkCard
              :work="work"
              :featured="!!work.featuredPosition"
              @feature="feature(work)"
              @delete="doomed = work"
            />
          </li>
        </ul>
        <BaseButton v-if="visible.length < matches.length" class="self-center" @click="shown += PAGE"
          >Load more</BaseButton
        >
      </section>
    </template>

    <ConfirmDialog
      :open="!!doomed"
      :title="`Delete ${doomed?.title}?`"
      message="The work and its file are deleted. This cannot be undone."
      :busy="deleting"
      @confirm="confirmDelete"
      @cancel="doomed = null"
    />
  </div>
</template>
