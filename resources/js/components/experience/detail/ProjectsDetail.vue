<script setup>
// What only a Projects entry shows.
import { computed } from 'vue'

import { filled } from '@/utils/experience'
import { pad2, plural } from '@/utils/format'

import DetailCard from './DetailCard.vue'
import ImageStandIn from './ImageStandIn.vue'
import TagList from './TagList.vue'

const props = defineProps({ entry: { type: Object, required: true } })

const project = computed(() => props.entry.projects)
const stack = computed(() =>
  [
    { label: 'Frontend', tags: project.value.frontend ?? [] },
    { label: 'Backend', tags: project.value.backend ?? [] },
    { label: 'Database', tags: project.value.database ?? [] },
  ].filter((group) => group.tags.length),
)
const technologies = computed(() => stack.value.reduce((sum, group) => sum + group.tags.length, 0))
const features = computed(() => filled(project.value.features))
</script>

<template>
  <section v-if="project.problem" class="card border-l-8! border-l-accent! p-6">
    <h2 class="t-label text-accent-ink">Problem statement</h2>
    <p class="mt-3 max-w-4xl text-lg break-words whitespace-pre-line">{{ project.problem }}</p>
  </section>

  <div v-if="project.screenshot || stack.length" class="grid gap-6 lg:grid-cols-12">
    <DetailCard
      v-if="project.screenshot"
      title="Screenshot"
      :meta="project.version"
      :class="stack.length ? 'lg:col-span-8' : 'lg:col-span-12'"
    >
      <div class="flex">
        <ImageStandIn :image="project.screenshot" :title="entry.title" icon="desktop_windows" />
      </div>
    </DetailCard>
    <DetailCard
      v-if="stack.length"
      title="Tech stack"
      :meta="plural(technologies, 'technology', 'technologies')"
      :class="project.screenshot ? 'lg:col-span-4' : 'lg:col-span-12'"
    >
      <div v-for="group in stack" :key="group.label" class="flex flex-col gap-2">
        <h3 class="t-micro text-muted">{{ group.label }}</h3>
        <TagList :tags="group.tags" />
      </div>
    </DetailCard>
  </div>

  <section v-if="features.length" class="flex flex-col gap-3" aria-label="Key features">
    <div class="flex flex-wrap items-baseline justify-between gap-2">
      <h2 class="t-h3 uppercase">Key features</h2>
      <span class="t-micro text-muted">{{ plural(features.length, 'feature', 'features') }}</span>
    </div>
    <ul class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
      <li v-for="(feature, index) in features" :key="feature.id" class="card flex flex-col gap-2 p-5">
        <span class="font-display text-3xl font-bold text-link">{{ pad2(index + 1) }}</span>
        <h3 class="t-h3 break-words">{{ feature.title }}</h3>
        <p v-if="feature.note" class="text-sm break-words text-muted">{{ feature.note }}</p>
      </li>
    </ul>
  </section>
</template>
