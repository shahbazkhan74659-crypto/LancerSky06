<script setup>
import { computed } from 'vue'

import ActivityCard from '@/components/home/ActivityCard.vue'
import DailyTasksCard from '@/components/home/DailyTasksCard.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseChip from '@/components/ui/BaseChip.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import EmptyState from '@/components/ui/EmptyState.vue'
import PageLink from '@/components/ui/PageLink.vue'
import { useHomeData } from '@/composables/useHomeData'
import { CLOSED_STAGES, LEAD_STAGES, PROJECT_STATUSES, TERRITORY } from '@/data/constants'
import { useProfileStore } from '@/stores/profile'
import { useServerClock } from '@/composables/useServerClock'
import { daysBetween, formatDate, formatDayMonth, relativeDay } from '@/utils/dates'
import { pad2, plural } from '@/utils/format'

// The leads, daily tasks, name and town are the signed-in user's own; the projects, activity and
// current clients are still sample data (see data/sample.js).
const profile = computed(() => useProfileStore().profile)
const { today, leads, directory, counts, failed, ready, followUps, overdue, isOverdue, clients, projects, activity } =
  useHomeData()

// The welcome card: the town and work type come from the profile, the sentence from the leads'
// follow-ups. The fixed words stand in while there is no profile.
const place = computed(
  () => [profile.value?.city, profile.value?.state].filter(Boolean).join(', ') || 'Dadra & Nagar Haveli',
)
const workType = computed(() => profile.value?.workType || 'Sole trader')
const summary = computed(() => {
  if (!ready.value) return `Here is what is happening with your leads in ${place.value}.`
  if (!followUps.value.length) return `No follow-ups scheduled for your leads in ${place.value}.`
  const due = followUps.value.filter((lead) => lead.followUp === today).length
  const late = overdue.value.length
  const urgent = [due && `${due} due today`, late && `${late} overdue`].filter(Boolean).join(' and ')
  const all = plural(followUps.value.length, 'follow-up')
  return `${all} scheduled for your leads in ${place.value}${urgent ? `: ${urgent}` : ''}.`
})

// The "Today" card follows the server's clock, in its time zone. The rest of the page still
// works from the device's date (`today`).
const { date: clockDate, clock, label: clockLabel } = useServerClock()
const clockYear = computed(() => clockDate.value.slice(0, 4))
const dayOfYear = computed(() => daysBetween(`${clockYear.value}-01-01`, clockDate.value) + 1)
const daysInYear = computed(() =>
  daysBetween(`${clockYear.value}-01-01`, `${Number(clockYear.value) + 1}-01-01`),
)

const quickActions = [
  { label: 'Add lead', icon: 'add_circle', to: { name: 'lead-new' } },
  { label: 'Add experience', icon: 'history_edu', to: { name: 'experience-new' } },
  { label: 'Add work', icon: 'add_photo_alternate', to: { name: 'work-new' } },
  { label: 'New post', icon: 'post_add', to: { name: 'post-new' } },
]

// Opportunities are the leads still being worked on: open and not yet won.
const opportunities = computed(
  () =>
    leads.value.filter((lead) => lead.status !== 'won' && !CLOSED_STAGES.includes(lead.status))
      .length,
)

const metrics = computed(() => [
  {
    label: 'Opportunities',
    note: 'Leads still in play',
    unit: 'Open',
    value: opportunities.value,
    color: 'text-link',
  },
  {
    label: 'Won',
    note: 'Closed client deals',
    unit: 'Clients',
    value: counts.value.won,
    color: 'text-success',
  },
  {
    label: 'Lost',
    note: 'Deals that did not close',
    unit: 'Missed',
    value: counts.value.lost,
    color: 'text-danger',
  },
])

const BAR = {
  primary: 'bg-primary',
  violet: 'bg-violet',
  teal: 'bg-teal',
  accent: 'bg-accent',
  success: 'bg-success',
  danger: 'bg-danger',
  neutral: 'bg-subtle',
}
const columns = computed(() =>
  LEAD_STAGES.map((stage) => ({
    ...stage,
    items: leads.value.filter((lead) => lead.status === stage.id),
  })),
)

const queue = computed(() => followUps.value.slice(0, 3))
</script>

<template>
  <div class="shell flex flex-col gap-6 py-6">
    <div
      class="flex flex-wrap items-center justify-between gap-3 bg-plinth px-4 py-3 text-plinth-ink"
    >
      <p class="flex flex-wrap items-center gap-3">
        <span class="t-micro bg-plinth-accent px-2 py-0.5 text-[#231b00]">Register</span>
        <span class="t-label">{{ profile ? `${profile.city} // ${profile.state}` : '-' }}</span>
      </p>
      <p class="t-micro text-plinth-muted">
        {{ plural(followUps.length, 'follow-up') }} scheduled ·
        <span class="text-white">{{ overdue.length }} overdue</span>
      </p>
    </div>

    <!-- Masthead -->
    <section class="grid gap-6 lg:grid-cols-12" aria-label="Today">
      <div class="card flex flex-col justify-between gap-4 p-5 lg:col-span-3">
        <p class="t-micro flex justify-between border-b-2 border-line pb-2">
          <span class="text-accent-ink">Today</span>
          <span class="text-muted">{{ clockYear }}</span>
        </p>
        <p class="font-display uppercase">
          <span class="t-label text-muted">{{ formatDate(clockDate, { weekday: 'long' }) }}</span>
          <span class="block text-7xl leading-none font-bold text-link">{{
            clockDate.slice(8)
          }}</span>
          <span class="t-label">{{ formatDate(clockDate, { month: 'long', year: 'numeric' }) }}</span>
          <span class="mt-2 block text-2xl font-bold tabular-nums">{{ clock }}</span>
        </p>
        <p class="t-micro flex justify-between gap-2 border-t-2 border-line pt-2 text-muted">
          <span>{{ clockLabel }}</span>
          <span class="text-success">Day {{ dayOfYear }}/{{ daysInYear }}</span>
        </p>
      </div>

      <div class="card flex flex-col justify-between gap-4 p-6 lg:col-span-6">
        <div>
          <p class="t-micro flex items-center gap-2 text-link">
            <span class="size-2.5 bg-primary" aria-hidden="true" /> Personal workspace
          </p>
          <h1 class="t-h1 mt-3">Welcome back{{ profile ? `, ${profile.name}` : '' }}</h1>
          <p class="mt-3 text-base text-muted">{{ summary }}</p>
        </div>
        <p
          class="t-micro flex flex-wrap justify-between gap-2 border-t-2 border-line pt-3 text-muted"
        >
          <span>{{ workType }} · Free to use</span>
          <span class="text-accent-ink">DNH local directory</span>
        </p>
      </div>

      <div class="card flex flex-col justify-between gap-4 p-5 lg:col-span-3">
        <h2 class="t-label border-b-2 border-line pb-2">Quick actions</h2>
        <div class="grid grid-cols-2 gap-3">
          <BaseButton
            v-for="action in quickActions"
            :key="action.label"
            variant="primary"
            size="sm"
            :icon="action.icon"
            :to="action.to"
            class="min-h-16 flex-col px-1!"
          >
            {{ action.label }}
          </BaseButton>
        </div>
        <p class="t-micro border-t-2 border-line pt-2 text-center text-muted">
          {{ plural(directory.length, 'business', 'businesses') }} in the directory
        </p>
      </div>
    </section>

    <!-- Numbers -->
    <section
      class="card grid divide-line max-md:divide-y-2 md:grid-cols-3 md:divide-x-2"
      aria-label="Lead totals"
    >
      <div
        v-for="(metric, index) in metrics"
        :key="metric.label"
        class="flex items-center justify-between gap-4 p-5"
      >
        <div>
          <p class="t-micro flex items-center gap-2 text-muted">
            <span class="size-2.5 bg-current" :class="metric.color" aria-hidden="true" />
            Ledger code // 0{{ index + 1 }}
          </p>
          <p class="t-label mt-2">{{ metric.label }}</p>
          <p class="text-[13px] text-muted">{{ metric.note }}</p>
        </div>
        <p class="text-right font-display">
          <span class="block text-5xl leading-none font-bold" :class="metric.color">{{
            pad2(metric.value)
          }}</span>
          <span class="t-micro text-muted">{{ metric.unit }}</span>
        </p>
      </div>
    </section>

    <!-- Pipeline and follow-ups -->
    <section class="grid gap-6 xl:grid-cols-12">
      <!-- With three follow-ups beside it, from xl the card is exactly as tall as that column
           (h-0 + min-h-full keeps its own content out of the row height) and the board scrolls
           inside if it needs more. With fewer, that column is too short for it, so the card
           takes its own height and the column stretches to match. -->
      <div
        class="card flex flex-col xl:col-span-8"
        :class="leads.length && queue.length === 3 && 'xl:h-0 xl:min-h-full'"
      >
        <div class="card-head">
          <div>
            <h2 class="t-h2 flex items-center gap-2">
              <BaseIcon name="view_kanban" class="text-link" /> Your pipeline
            </h2>
            <p class="text-xs text-muted">Track outreach from first touch to closed deal.</p>
          </div>
          <BaseButton size="sm" icon-right="arrow_forward" :to="{ name: 'leads', query: { view: 'board' } }">
            Open board
          </BaseButton>
        </div>
        <EmptyState
          v-if="!leads.length"
          class="m-4 flex-1 justify-center py-8!"
          icon="filter_none"
          :title="failed ? 'Your leads could not be loaded' : 'No leads in pipeline yet'"
          :message="
            failed
              ? 'Check your connection and reload the page.'
              : 'Save a business from the directory to start tracking calls, visits and notes.'
          "
        >
          <BaseButton variant="primary">Explore directory</BaseButton>
        </EmptyState>
        <div v-else class="scroll-area-x flex min-h-0 flex-1" tabindex="0" role="region" aria-label="Pipeline board">
          <div class="grid w-full min-w-[56rem] grid-cols-7 divide-x-2 divide-line">
            <div v-for="column in columns" :key="column.id" class="flex min-w-0 flex-col">
              <div class="h-1.5" :class="BAR[column.tone]" aria-hidden="true" />
              <h3
                class="t-micro flex h-[3.05rem] items-center justify-between gap-1 border-b-2 border-line bg-raised px-2"
              >
                <span class="min-w-0 leading-tight">{{ column.label }}</span>
                <span class="border border-line px-1.5">{{ column.items.length }}</span>
              </h3>
              <ul class="flex min-h-56 flex-1 flex-col gap-2 bg-well p-2">
                <li v-for="lead in column.items.slice(0, 3)" :key="lead.id">
                  <PageLink
                    :to="{ name: 'lead', params: { id: lead.id } }"
                    class="block w-full border-2 border-line bg-surface p-2 text-left hover:border-primary"
                  >
                    <span class="t-micro block text-accent-ink">{{ lead.code }}</span>
                    <span class="t-label mt-1 block text-[11px]! break-words">{{ lead.name }}</span>
                    <span class="block text-xs text-muted">{{ lead.city }}</span>
                    <span
                      v-if="lead.followUp"
                      class="t-micro mt-2 flex items-center gap-1 border-t border-line pt-1.5"
                      :class="isOverdue(lead) ? 'text-danger' : 'text-success'"
                    >
                      <BaseIcon name="event" :size="13" />
                      {{ formatDayMonth(lead.followUp) }}
                    </span>
                  </PageLink>
                </li>
                <li v-if="column.items.length > 3">
                  <!-- The rest of this stage: the board, filtered to it. -->
                  <PageLink
                    :to="{ name: 'leads', query: { view: 'board', status: column.id } }"
                    class="t-micro block w-full py-1 text-center text-link underline"
                  >
                    +{{ column.items.length - 3 }} more
                  </PageLink>
                </li>
                <li v-if="!column.items.length" class="t-micro m-auto text-subtle">Empty</li>
              </ul>
            </div>
          </div>
        </div>
      </div>

      <div class="flex flex-col gap-4 xl:col-span-4">
        <div class="card card-head">
          <div>
            <h2 class="t-h2 flex items-center gap-2">
              <BaseIcon name="assignment_late" class="text-accent-ink" /> Follow up next
            </h2>
            <p class="text-xs text-muted">Soonest first.</p>
          </div>
          <BaseChip tone="accent" solid>{{ plural(followUps.length, 'docket') }}</BaseChip>
        </div>
        <article v-for="(lead, index) in queue" :key="lead.id" class="card p-4">
          <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
              <p
                class="t-micro flex items-center gap-2"
                :class="isOverdue(lead) ? 'text-danger' : 'text-accent-ink'"
              >
                <span class="size-2 bg-current" aria-hidden="true" />
                Ticket #00{{ index + 1 }} //
                {{ isOverdue(lead) ? 'Overdue' : lead.priority ? 'High priority' : 'Scheduled' }}
              </p>
              <h3 class="t-h3 mt-1 uppercase">{{ lead.name }}</h3>
              <p class="text-[13px] text-muted">{{ lead.category }} · {{ lead.city }}</p>
            </div>
            <BaseButton size="sm" :to="{ name: 'lead', params: { id: lead.id } }"
              >Open<span class="sr-only"> {{ lead.name }}</span></BaseButton
            >
          </div>
          <div
            class="mt-3 flex flex-wrap items-start justify-between gap-2 border-t-2 border-dashed border-line pt-3"
          >
            <p class="flex min-w-0 flex-1 items-start gap-1.5 text-[13px]">
              <BaseIcon name="edit_note" :size="17" class="text-success" />
              {{ lead.followUpNote || 'No note added.' }}
            </p>
            <span class="t-micro text-muted">{{ relativeDay(lead.followUp) }}</span>
          </div>
        </article>
        <EmptyState
          v-if="!queue.length"
          class="flex-1 justify-center py-8!"
          icon="event_available"
          title="All clear"
          message="No follow-ups are scheduled."
        />
      </div>
    </section>

    <!-- Running projects, today's tasks and activity -->
    <section class="grid gap-6 lg:grid-cols-12">
      <div class="card lg:col-span-6">
        <div class="card-head">
          <div>
            <p class="t-micro text-link">Projects</p>
            <h2 class="t-h2">My running projects</h2>
          </div>
          <p class="t-h3 text-accent-ink">{{ projects.length }} running</p>
        </div>
        <EmptyState
          v-if="!projects.length"
          class="m-4"
          icon="folder_open"
          title="No running projects"
          message="Projects you start, for clients or for yourself, will be listed here."
        />
        <!-- Four rows (4 x 4.5rem) show at once; the rest scroll inside the card. -->
        <ul
          v-else
          class="scroll-area max-h-[18rem]"
          tabindex="0"
          role="region"
          aria-label="Running projects"
        >
          <li
            v-for="project in projects"
            :key="project.id"
            class="flex h-[4.5rem] items-center justify-between gap-3 border-b-2 border-line px-4 last:border-b-0"
          >
            <div class="min-w-0">
              <p class="t-label truncate">{{ project.name }}</p>
              <p class="truncate text-[13px] text-muted">{{ project.type }}</p>
            </div>
            <BaseChip :tone="PROJECT_STATUSES[project.status]" class="shrink-0">{{
              project.status
            }}</BaseChip>
          </li>
        </ul>
      </div>

      <div class="lg:col-span-3 [&>.card]:h-full">
        <DailyTasksCard :today="clockDate" />
      </div>
      <div class="lg:col-span-3 [&>.card]:h-full">
        <ActivityCard :activity="activity" />
      </div>
    </section>

    <!-- Current clients (three at a time) -->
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
  </div>
</template>
