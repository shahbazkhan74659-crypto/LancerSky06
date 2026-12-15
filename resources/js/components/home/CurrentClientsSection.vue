<script setup>
// "Current Clients": the clients being worked with right now, three at a time. HIDDEN for now:
// Home does not show it because it has no backend (its clients are samples from data/sample.js).
// To show it again, import this file in views/HomeView.vue and put
// `<CurrentClientsSection :clients="clients" />` after the running projects and tasks row; the
// `clients` come from `useHomeData()`.
import BaseChip from '@/components/ui/BaseChip.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import PageLink from '@/components/ui/PageLink.vue'
import { formatDate, relativeDay } from '@/utils/dates'

defineProps({ clients: { type: Array, required: true } })
</script>

<template>
<section v-if="clients.length" aria-labelledby="current-clients">
  <div class="mb-4 flex flex-wrap items-end justify-between gap-3 border-b-2 border-line pb-3">
    <div>
      <h2 id="current-clients" class="t-h2 flex items-center gap-2">
        <span class="size-3 bg-primary" aria-hidden="true" /> Current Clients
      </h2>
      <p class="text-[13px] text-muted">The clients you are working with right now.</p>
    </div>
    <PageLink class="t-label flex items-center gap-1 py-1 text-link hover:underline">
      View Full History <BaseIcon name="arrow_forward" :size="16" />
    </PageLink>
  </div>
  <ul class="grid gap-6 md:grid-cols-3">
    <li v-for="client in clients" :key="client.id" class="card flex flex-col">
      <div class="card-head py-2!">
        <BaseChip tone="accent" solid>{{ client.service }}</BaseChip>
        <span class="t-micro text-muted">{{ client.city }}</span>
      </div>
      <div class="flex flex-1 flex-col gap-3 p-4">
        <div class="flex items-start justify-between gap-3">
          <div class="min-w-0">
            <h3 class="t-h3 uppercase">{{ client.name }}</h3>
            <p class="text-[13px] text-muted">{{ client.category }} · {{ client.area }}</p>
          </div>
          <BaseChip tone="accent" class="shrink-0">In progress</BaseChip>
        </div>
        <div class="flex-1 border-2 border-line bg-raised p-3">
          <p class="t-micro text-muted">Requirement</p>
          <p class="text-[13px]">{{ client.requirement }}</p>
        </div>
        <p class="t-micro flex items-center justify-between gap-2 text-danger">
          <span class="flex items-center gap-1"><BaseIcon name="event" :size="13" /> Deadline</span>
          <span>
            {{ formatDate(client.deadline) }} · {{ relativeDay(client.deadline) }}
          </span>
        </p>
        <div>
          <p class="t-micro flex justify-between text-muted">
            <span>Progress</span>
            <span class="text-success">{{ client.progress }}%</span>
          </p>
          <div
            class="mt-1 h-2 border-2 border-line bg-highest"
            role="progressbar"
            aria-label="Project progress"
            aria-valuemin="0"
            aria-valuemax="100"
            :aria-valuenow="client.progress"
          >
            <div class="h-full bg-success" :style="{ width: `${client.progress}%` }" />
          </div>
        </div>
      </div>
    </li>
  </ul>
</section>
</template>
