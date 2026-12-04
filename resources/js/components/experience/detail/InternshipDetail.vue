<script setup>
// What only an Internship entry shows.
import { computed } from 'vue'

import BaseButton from '@/components/ui/BaseButton.vue'
import BaseChip from '@/components/ui/BaseChip.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import { filled } from '@/utils/experience'
import { displayUrl, formatBytes, pad2, plural } from '@/utils/format'

import DetailCard from './DetailCard.vue'
import ImageStandIn from './ImageStandIn.vue'
import TagList from './TagList.vue'

const props = defineProps({ entry: { type: Object, required: true } })

const internship = computed(() => props.entry.internship)
const work = computed(() => filled(internship.value.work))
const projects = computed(() => filled(internship.value.projects))
</script>

<template>
  <div class="grid gap-6 lg:grid-cols-12">
    <DetailCard
      v-if="work.length"
      title="What I worked on"
      :meta="plural(work.length, 'item', 'items')"
      :class="internship.certificate ? 'lg:col-span-8' : 'lg:col-span-12'"
    >
      <ol class="flex flex-col gap-4">
        <li
          v-for="(row, index) in work"
          :key="row.id"
          class="flex gap-4 border-b-2 border-line pb-4 last:border-b-0 last:pb-0"
        >
          <span class="t-h3 text-link">{{ pad2(index + 1) }}</span>
          <p class="min-w-0 break-words">{{ row.text }}</p>
        </li>
      </ol>
    </DetailCard>

    <!-- Viewing and downloading need the stored file; those buttons do nothing until then. -->
    <DetailCard
      v-if="internship.certificate"
      title="Certificate"
      meta="Image"
      :class="work.length ? 'lg:col-span-4' : 'lg:col-span-12'"
    >
      <div class="flex border-2 border-line bg-well p-2">
        <ImageStandIn
          :image="internship.certificate"
          title="Certificate of completion"
          icon="verified"
        />
      </div>
      <p class="t-micro break-all text-subtle">
        {{ internship.certificate.name }} · {{ formatBytes(internship.certificate.size) }}
      </p>
      <div class="flex flex-wrap gap-3">
        <BaseButton size="sm" icon="visibility">View full size</BaseButton>
        <BaseButton size="sm" icon="download">Download</BaseButton>
      </div>
      <p class="mt-auto flex items-center gap-2 text-sm text-muted">
        <BaseIcon name="lock" :size="16" /> Only you can see this certificate.
      </p>
    </DetailCard>
  </div>

  <section v-if="projects.length" class="flex flex-col gap-3" aria-label="Projects built here">
    <div class="flex flex-wrap items-baseline justify-between gap-2">
      <h2 class="t-h3 uppercase">Projects built here</h2>
      <span class="t-micro text-muted">{{ plural(projects.length, 'project', 'projects') }}</span>
    </div>
    <ul class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
      <li v-for="(project, index) in projects" :key="project.id" class="card flex flex-col gap-3 p-5">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <span class="font-display text-3xl font-bold text-link">{{ pad2(index + 1) }}</span>
          <BaseChip v-if="project.category" tone="accent">{{ project.category }}</BaseChip>
        </div>
        <h3 class="t-h3 break-words">{{ project.name }}</h3>
        <p v-if="project.description" class="text-sm break-words text-muted">
          {{ project.description }}
        </p>
        <TagList v-if="project.tools?.length" :tags="project.tools" />
        <a
          v-if="project.url"
          :href="project.url"
          target="_blank"
          rel="noopener noreferrer"
          class="t-micro mt-auto flex items-center gap-1 py-1 break-all text-link"
          ><BaseIcon name="open_in_new" :size="15" /> {{ displayUrl(project.url) }}</a
        >
      </li>
    </ul>
  </section>
</template>
