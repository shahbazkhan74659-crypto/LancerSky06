<script setup>
// What only a Job entry shows.
import { computed } from 'vue'

import BaseChip from '@/components/ui/BaseChip.vue'
import { filled, monthYear, monthsWorked } from '@/utils/experience'
import { pad2, plural } from '@/utils/format'

import DetailCard from './DetailCard.vue'
import StatBlocks from './StatBlocks.vue'
import TagList from './TagList.vue'

const props = defineProps({ entry: { type: Object, required: true } })

const job = computed(() => props.entry.job)
const responsibilities = computed(() => filled(job.value.responsibilities))
const achievements = computed(() => filled(job.value.achievements))
const milestones = computed(() => filled(job.value.milestones))
const hasSkills = computed(() => Boolean(job.value.focus || job.value.skills?.length))
const months = computed(() => monthsWorked(props.entry))
</script>

<template>
  <div v-if="responsibilities.length || hasSkills" class="grid gap-6 lg:grid-cols-12">
    <DetailCard
      v-if="responsibilities.length"
      title="Role & responsibilities"
      :meta="plural(responsibilities.length, 'item', 'items')"
      :class="hasSkills ? 'lg:col-span-8' : 'lg:col-span-12'"
    >
      <ol class="flex flex-col gap-4">
        <li
          v-for="(row, index) in responsibilities"
          :key="row.id"
          class="flex gap-4 border-b-2 border-line pb-4 last:border-b-0 last:pb-0"
        >
          <span class="t-h3 text-link">{{ pad2(index + 1) }}</span>
          <div class="min-w-0">
            <BaseChip v-if="row.role" tone="primary">{{ row.role }}</BaseChip>
            <p class="mt-1 break-words">{{ row.text }}</p>
          </div>
        </li>
      </ol>
    </DetailCard>
    <DetailCard
      v-if="hasSkills"
      title="Speciality & skills"
      meta="Core stack"
      :class="responsibilities.length ? 'lg:col-span-4' : 'lg:col-span-12'"
    >
      <div v-if="job.focus">
        <h3 class="t-micro text-muted">Primary focus</h3>
        <p class="mt-1 break-words">{{ job.focus }}</p>
      </div>
      <div v-if="job.skills?.length" class="flex flex-col gap-2">
        <h3 class="t-micro text-muted">Technical skills</h3>
        <TagList :tags="job.skills" />
      </div>
    </DetailCard>
  </div>

  <section v-if="achievements.length" class="flex flex-col gap-3" aria-label="Key achievements">
    <h2 class="t-h3 uppercase">Key achievements</h2>
    <StatBlocks :items="achievements" />
  </section>

  <DetailCard
    v-if="milestones.length"
    title="Career timeline"
    :meta="plural(milestones.length, 'milestone', 'milestones')"
  >
    <div class="grid gap-6 lg:grid-cols-12">
      <div class="flex flex-col gap-4 border-2 border-line bg-well p-4 lg:col-span-4">
        <div v-if="months">
          <p class="t-micro text-muted">Tenure</p>
          <p class="font-display text-4xl font-bold text-primary">
            {{ plural(months, 'month', 'months') }}
          </p>
        </div>
        <ol class="flex flex-col gap-2 border-t-2 border-line pt-3">
          <li
            v-for="(row, index) in milestones"
            :key="row.id"
            class="flex justify-between gap-3"
          >
            <span class="t-micro min-w-0 break-words">{{ pad2(index + 1) }} {{ row.title }}</span>
            <span class="t-micro shrink-0 text-muted">{{ monthYear(row.month) }}</span>
          </li>
        </ol>
      </div>
      <ol class="flex flex-col gap-5 border-l-2 border-line lg:col-span-8">
        <li v-for="row in milestones" :key="row.id" class="relative pl-6">
          <span class="absolute top-1 -left-[7px] size-3 bg-primary" aria-hidden="true" />
          <div class="flex flex-wrap items-baseline justify-between gap-2">
            <h3 class="t-h3 break-words">{{ row.title }}</h3>
            <BaseChip v-if="row.month" tone="accent">{{ monthYear(row.month) }}</BaseChip>
          </div>
          <p v-if="row.note" class="mt-1 text-sm break-words text-muted">{{ row.note }}</p>
        </li>
      </ol>
    </div>
  </DetailCard>
</template>
