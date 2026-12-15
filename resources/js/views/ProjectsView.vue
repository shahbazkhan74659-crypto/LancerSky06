<script setup>
// The owner's coding and web projects: the one marked as featured large at the top, then every
// other as a full-width row. While filtering or searching, the Featured block is hidden and the
// list shows every match, so no project is ever on the page twice.
import { computed, ref, watch } from 'vue'

import PageSkeleton from '@/components/skeletons/PageSkeleton.vue'
import ProjectCard from '@/components/projects/ProjectCard.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseField from '@/components/ui/BaseField.vue'
import ConfirmDialog from '@/components/ui/ConfirmDialog.vue'
import EmptyState from '@/components/ui/EmptyState.vue'
import SegmentedControl from '@/components/ui/SegmentedControl.vue'
import { useFirstLoad } from '@/composables/useFirstLoad'
import { useKeptList } from '@/composables/useKeptList'
import { useToast } from '@/composables/useToast'
import { WEB_PROJECT_TYPES } from '@/data/constants'
import { useProjectsStore } from '@/stores/projects'

const PAGE = 8
const TYPES = [
  { value: 'all', label: 'All' },
  ...Object.entries(WEB_PROJECT_TYPES).map(([value, label]) => ({ value, label })),
]
const STATUSES = [
  { value: 'all', label: 'Any status' },
  { value: 'progress', label: 'In progress' },
  { value: 'live', label: 'Live' },
  { value: 'archived', label: 'Archived' },
]
const SORTS = [
  { value: 'newest', label: 'Newest first' },
  { value: 'oldest', label: 'Oldest first' },
  { value: 'title', label: 'Title A to Z' },
]
// By the day a project was added: ids only grow, so a higher id was added later.
const ORDER = {
  newest: (a, b) => b.id - a.id,
  oldest: (a, b) => a.id - b.id,
  title: (a, b) => a.title.localeCompare(b.title),
}

const store = useProjectsStore()
// The first load of this page: nothing stored yet, so the whole page shows as a skeleton.
const loading = useFirstLoad(
  () => store.status,
  () => store.items.length > 0,
)
store.load()
useKeptList(() => store.load())
const toast = useToast()

/** Run a change on the server and say so if it fails. */
async function run(change) {
  const result = await change()
  if (!result.ok) toast.error(result.error)
}

const type = ref('all')
const status = ref('all')
const search = ref('')
const sort = ref('newest')
const shown = ref(PAGE)

watch([type, status, search, sort], () => (shown.value = PAGE))

const figures = computed(() => [
  { label: 'Total', count: store.items.length },
  ...STATUSES.slice(1).map(({ value, label }) => ({
    label,
    count: store.items.filter((project) => project.status === value).length,
  })),
])

const filtering = computed(
  () => type.value !== 'all' || status.value !== 'all' || !!search.value.trim(),
)
const featured = computed(() => (filtering.value ? undefined : store.featured))
const matches = computed(() => {
  const term = search.value.trim().toLowerCase()
  return store.items
    .filter(
      (project) =>
        (type.value === 'all' || project.type === type.value) &&
        (status.value === 'all' || project.status === status.value) &&
        (!term || `${project.title} ${project.tags.join(' ')}`.toLowerCase().includes(term)) &&
        project !== featured.value,
    )
    .sort(ORDER[sort.value])
})
const visible = computed(() => matches.value.slice(0, shown.value))

function reset() {
  type.value = 'all'
  status.value = 'all'
  search.value = ''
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
  toast.success('Project deleted')
}
</script>

<template>
  <PageSkeleton
    v-if="loading"
    label="Loading your projects…"
    :figures="3" body="featured-rows"
  />
  <div v-else class="shell flex flex-col gap-8 py-6">
    <header class="card flex flex-wrap items-end justify-between gap-5 p-5 sm:p-8">
      <div class="min-w-0">
        <h1 class="t-display">Projects</h1>
        <p class="mt-2 text-muted">Websites, apps, SEO and design work I have built or am building.</p>
      </div>
      <div class="flex flex-wrap items-center gap-x-8 gap-y-4">
        <dl class="flex flex-wrap gap-6">
          <div v-for="figure in figures" :key="figure.label" class="flex flex-col">
            <dt class="t-micro text-subtle">{{ figure.label }}</dt>
            <dd class="t-h2">{{ figure.count }}</dd>
          </div>
        </dl>
        <BaseButton variant="primary" size="lg" icon="add_circle" :to="{ name: 'project-new' }"
          >Add project</BaseButton
        >
      </div>
    </header>

    <div v-if="store.items.length" class="flex flex-wrap items-center gap-4">
      <SegmentedControl v-model="type" label="Type of project" :options="TYPES" />
      <SegmentedControl v-model="status" label="Status" :options="STATUSES" />
      <BaseField
        v-model="search"
        class="min-w-0 flex-1 basis-60"
        label="Search title or technology"
        hide-label
        icon="search"
        type="search"
        placeholder="Search title or technology"
      />
      <BaseField v-model="sort" class="w-48" as="select" label="Sort order" hide-label :options="SORTS" />
    </div>

    <EmptyState
      v-if="store.status === 'error' && !store.items.length"
      icon="cloud_off"
      eyebrow="Not loaded"
      title="Your projects could not be loaded"
      message="Check your connection and try again."
    >
      <BaseButton variant="primary" @click="store.load()">Try again</BaseButton>
    </EmptyState>


    <EmptyState
      v-else-if="!store.items.length"
      icon="work"
      title="No projects yet"
      message="Your websites, apps, SEO and design work will show here."
    >
      <BaseButton variant="primary" :to="{ name: 'project-new' }">Add your first project</BaseButton>
    </EmptyState>

    <template v-else>
      <section v-if="featured" class="flex flex-col gap-4" aria-labelledby="featured-project">
        <h2 id="featured-project" class="t-h2">Featured</h2>
        <ProjectCard
          :project="featured"
          featured
          @status="run(() => store.setStatus(featured.id, $event))"
          @feature="run(() => store.toggleFeatured(featured.id))"
          @like="run(() => store.toggleLike(featured.id))"
          @delete="doomed = featured"
        />
      </section>

      <EmptyState
        v-if="filtering && !matches.length"
        icon="filter_alt_off"
        title="No matching projects"
        message="Try another search or filter."
      >
        <BaseButton variant="primary" @click="reset">Clear filters</BaseButton>
      </EmptyState>

      <section v-else-if="matches.length" class="flex flex-col gap-4" aria-labelledby="all-projects">
        <div class="flex flex-wrap items-baseline justify-between gap-2 border-b-2 border-line pb-2">
          <h2 id="all-projects" class="t-h2">{{ filtering ? 'Matching projects' : 'All projects' }}</h2>
          <p class="t-label text-subtle" role="status">
            Showing {{ visible.length }} of {{ matches.length }}
          </p>
        </div>
        <ul class="flex flex-col gap-5">
          <li v-for="project in visible" :key="project.id">
            <ProjectCard
              :project="project"
              @status="run(() => store.setStatus(project.id, $event))"
              @feature="run(() => store.toggleFeatured(project.id))"
              @like="run(() => store.toggleLike(project.id))"
              @delete="doomed = project"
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
      message="The project, its screenshot, likes and comments are deleted. This cannot be undone."
      :busy="deleting"
      @confirm="confirmDelete"
      @cancel="doomed = null"
    />
  </div>
</template>
