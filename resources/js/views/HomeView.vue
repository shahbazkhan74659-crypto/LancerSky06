<script setup>
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseChip from '@/components/ui/BaseChip.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import EmptyState from '@/components/ui/EmptyState.vue'
import PageLink from '@/components/ui/PageLink.vue'
import { useHomeData } from '@/composables/useHomeData'
import { LEAD_STAGES, TERRITORY } from '@/data/constants'
import { daysBetween, formatDate, formatDayMonth, relativeDay } from '@/utils/dates'
import { pad2, plural } from '@/utils/format'

// Sample data for now (see data/sample.js).
const { today, profile, leads, directory, counts, followUps, overdue, isOverdue, suggestions } =
  useHomeData()

const now = new Date()
const dayOfYear = daysBetween(`${now.getFullYear()}-01-01`, today) + 1
const daysInYear = daysBetween(`${now.getFullYear()}-01-01`, `${now.getFullYear() + 1}-01-01`)

const metrics = [
  {
    label: 'Saved leads',
    note: 'Everything in your register',
    unit: 'Records',
    value: leads.length,
    color: 'text-link',
  },
  {
    label: 'Contacted',
    note: 'Waiting on a first reply',
    unit: 'In outreach',
    value: counts.contacted,
    color: 'text-accent-ink',
  },
  {
    label: 'Won',
    note: 'Closed client deals',
    unit: 'Clients',
    value: counts.won,
    color: 'text-success',
  },
]

const BAR = {
  primary: 'bg-primary',
  violet: 'bg-violet',
  teal: 'bg-teal',
  accent: 'bg-accent',
  success: 'bg-success',
  danger: 'bg-danger',
  neutral: 'bg-subtle',
}
const columns = LEAD_STAGES.map((stage) => ({
  ...stage,
  items: leads.filter((lead) => lead.status === stage.id),
}))

const queue = followUps.slice(0, 3)

const steps = [
  {
    title: 'Create your profile',
    text: 'Add your name, skills and a short bio.',
    done: !!(profile.name && profile.skills.length),
    action: 'Edit',
  },
  {
    title: 'Find your first lead',
    text: `Look through local businesses in ${TERRITORY}.`,
    done: leads.length > 0,
    action: 'Browse',
  },
  {
    title: 'Save it to your list',
    text: 'Keep contact names and private notes for each business.',
    done: leads.some((l) => l.contact),
    action: 'Add',
  },
  {
    title: 'Contact the business',
    text: 'Pitch your service, then move the lead forward.',
    done: leads.some((l) => l.status !== 'new'),
    action: 'Open',
  },
]
const checklist = { steps, done: steps.filter((s) => s.done).length }

const plan = [
  {
    title: 'Clients & Work',
    text: 'Win retainer work with hospitality and manufacturing businesses across Silvassa.',
    target: 'Target: 15 clients',
    color: 'text-link',
  },
  {
    title: 'Projects & Blogs',
    text: 'Publish monthly case studies on local web design, SEO and GST-ready invoicing.',
    target: 'Target: 12 posts',
    color: 'text-accent-ink',
  },
  {
    title: 'Leads & Map',
    text: 'Map businesses along the Vapi–Silvassa belt into one local lead register.',
    target: 'Target: 200 leads',
    color: 'text-success',
  },
]
</script>

<template>
  <div class="shell flex flex-col gap-6 py-6">
    <div
      class="flex flex-wrap items-center justify-between gap-3 bg-plinth px-4 py-3 text-plinth-ink"
    >
      <p class="flex flex-wrap items-center gap-3">
        <span class="t-micro bg-plinth-accent px-2 py-0.5 text-[#231b00]">Register</span>
        <span class="t-label">{{ profile.city }} // {{ profile.state }}</span>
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
          <span class="text-muted">{{ now.getFullYear() }}</span>
        </p>
        <p class="font-display uppercase">
          <span class="t-label text-muted">{{ formatDate(today, { weekday: 'long' }) }}</span>
          <span class="block text-7xl leading-none font-bold text-link">{{
            pad2(now.getDate())
          }}</span>
          <span class="t-label">{{ formatDate(today, { month: 'long', year: 'numeric' }) }}</span>
        </p>
        <p class="t-micro flex justify-between gap-2 border-t-2 border-line pt-2 text-muted">
          <span>IST (UTC+05:30)</span>
          <span class="text-success">Day {{ dayOfYear }}/{{ daysInYear }}</span>
        </p>
      </div>

      <div class="card flex flex-col justify-between gap-4 p-6 lg:col-span-6">
        <div>
          <p class="t-micro flex items-center gap-2 text-link">
            <span class="size-2.5 bg-primary" aria-hidden="true" /> Personal workspace
          </p>
          <h1 class="t-h1 mt-3">Welcome back, {{ profile.name }}</h1>
          <p class="mt-3 text-base text-muted">
            Here is what is happening with your leads in Dadra &amp; Nagar Haveli.
          </p>
        </div>
        <p
          class="t-micro flex flex-wrap justify-between gap-2 border-t-2 border-line pt-3 text-muted"
        >
          <span>Sole trader · Free to use</span>
          <span class="text-accent-ink">DNH local directory</span>
        </p>
      </div>

      <div class="card flex flex-col justify-between gap-4 p-5 lg:col-span-3">
        <h2 class="t-label border-b-2 border-line pb-2">Quick actions</h2>
        <div class="flex flex-col gap-3">
          <BaseButton variant="primary" size="lg" icon="add_circle" block> Add lead </BaseButton>
          <BaseButton size="lg" icon="manage_search" block> Browse leads </BaseButton>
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
    <section class="grid items-start gap-6 xl:grid-cols-12">
      <div class="card xl:col-span-8">
        <div class="card-head">
          <div>
            <h2 class="t-h2 flex items-center gap-2">
              <BaseIcon name="view_kanban" class="text-link" /> Your pipeline
            </h2>
            <p class="text-xs text-muted">Track outreach from first touch to closed deal.</p>
          </div>
          <BaseButton size="sm" icon-right="arrow_forward"> Open board </BaseButton>
        </div>
        <EmptyState
          v-if="!leads.length"
          class="m-4"
          icon="filter_none"
          title="No leads in pipeline yet"
          message="Save a business from the directory to start tracking calls, visits and notes."
        >
          <BaseButton variant="primary">Explore directory</BaseButton>
        </EmptyState>
        <div v-else class="overflow-x-auto" tabindex="0" role="region" aria-label="Pipeline board">
          <div class="grid min-w-[56rem] grid-cols-7 divide-x-2 divide-line">
            <div v-for="column in columns" :key="column.id" class="flex min-w-0 flex-col">
              <div class="h-1.5" :class="BAR[column.tone]" aria-hidden="true" />
              <h3
                class="t-micro flex items-center justify-between gap-1 border-b-2 border-line bg-raised px-2 py-2"
              >
                <span class="min-w-0 leading-tight">{{ column.label }}</span>
                <span class="border border-line px-1.5">{{ column.items.length }}</span>
              </h3>
              <ul class="flex min-h-56 flex-1 flex-col gap-2 bg-well p-2">
                <li v-for="lead in column.items.slice(0, 3)" :key="lead.id">
                  <PageLink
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
                  <PageLink class="t-micro block w-full py-1 text-center text-link underline">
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
            <BaseButton size="sm"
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
          icon="event_available"
          title="All clear"
          message="No follow-ups are scheduled."
        />
        <BaseButton v-else icon="calendar_month">Open week planner</BaseButton>
      </div>
    </section>

    <!-- Checklist and plan -->
    <section class="grid gap-6 lg:grid-cols-2">
      <div class="card">
        <div class="card-head">
          <div>
            <p class="t-micro text-link">Onboarding</p>
            <h2 class="t-h2">Get started checklist</h2>
          </div>
          <p class="t-h3 text-accent-ink">
            {{ checklist.done }} / {{ checklist.steps.length }} complete
          </p>
        </div>
        <div class="grid grid-cols-4 gap-0.5" aria-hidden="true">
          <span
            v-for="n in 4"
            :key="n"
            class="h-1.5"
            :class="n <= checklist.done ? 'bg-accent' : 'bg-highest'"
          />
        </div>
        <ol>
          <li
            v-for="(step, index) in checklist.steps"
            :key="step.title"
            class="flex items-start gap-3 border-b-2 border-line p-4 last:border-b-0"
          >
            <span
              class="t-label flex size-8 shrink-0 items-center justify-center border-2 border-line"
              :class="step.done ? 'bg-accent text-on-accent' : 'bg-raised'"
            >
              <BaseIcon v-if="step.done" name="check" :label="'Done'" />
              <template v-else>0{{ index + 1 }}</template>
            </span>
            <div class="min-w-0 flex-1">
              <p class="t-label" :class="step.done && 'text-muted line-through'">
                [0{{ index + 1 }}] {{ step.title }}
              </p>
              <p class="text-[13px] text-muted">{{ step.text }}</p>
            </div>
            <PageLink
              v-if="!step.done"
              class="t-label flex items-center gap-1 py-1 text-link hover:underline"
            >
              {{ step.action }} <BaseIcon name="arrow_forward" :size="15" />
            </PageLink>
          </li>
        </ol>
      </div>

      <div class="card flex flex-col">
        <div
          class="flex flex-wrap items-center justify-between gap-2 border-b-2 border-line bg-plinth px-5 py-4 text-plinth-ink"
        >
          <p class="t-h3 flex items-center gap-2 uppercase">
            <BaseIcon name="lock" class="text-plinth-accent" /> Private for one year, before the
            public launch.
          </p>
          <span class="t-micro bg-plinth-deep px-2 py-1">Year 01</span>
        </div>
        <div class="border-b-2 border-line bg-raised px-5 py-4">
          <p class="t-micro text-muted">Strategy register</p>
          <h2 class="t-h2">My plan for this year</h2>
          <p class="text-[13px] text-muted">Where LancerSky should take the freelance practice.</p>
        </div>
        <ol class="grid flex-1 divide-line max-sm:divide-y-2 sm:grid-cols-3 sm:divide-x-2">
          <li
            v-for="(item, index) in plan"
            :key="item.title"
            class="flex flex-col justify-between gap-4 bg-well p-4"
          >
            <div>
              <p class="font-display text-4xl font-bold" :class="item.color">0{{ index + 1 }}</p>
              <h3 class="t-label mt-2">{{ item.title }}</h3>
              <p class="mt-2 text-[13px] text-muted">{{ item.text }}</p>
            </div>
            <p class="t-micro border-t-2 border-line pt-2" :class="item.color">
              {{ item.target }}
            </p>
          </li>
        </ol>
      </div>
    </section>

    <!-- Directory suggestions -->
    <section v-if="suggestions.length" aria-labelledby="suggested">
      <div class="mb-4 flex flex-wrap items-end justify-between gap-3 border-b-2 border-line pb-3">
        <div>
          <h2 id="suggested" class="t-h2 flex items-center gap-2">
            <span class="size-3 bg-primary" aria-hidden="true" /> Recently added leads
          </h2>
          <p class="text-[13px] text-muted">
            Businesses in the directory that you have not saved yet.
          </p>
        </div>
        <PageLink class="t-label flex items-center gap-1 py-1 text-link hover:underline">
          View full directory <BaseIcon name="arrow_forward" :size="16" />
        </PageLink>
      </div>
      <ul class="grid gap-6 md:grid-cols-3">
        <li v-for="entry in suggestions" :key="entry.id" class="card flex flex-col">
          <div class="card-head py-2!">
            <BaseChip tone="accent" solid>{{ entry.needs[0] }}</BaseChip>
            <span class="t-micro text-muted">{{ entry.city }}</span>
          </div>
          <div class="flex flex-1 flex-col gap-3 p-4">
            <div class="flex justify-end">
              <BaseChip tone="accent">Not contacted</BaseChip>
            </div>
            <div>
              <h3 class="t-h3 uppercase">{{ entry.name }}</h3>
              <p class="text-[13px] text-muted">{{ entry.category }} · {{ entry.area }}</p>
            </div>
            <div class="flex-1 border-2 border-line bg-raised p-3">
              <p class="t-micro text-muted">Observed need</p>
              <p class="text-[13px]">{{ entry.need }}</p>
            </div>
            <BaseButton icon="bookmark_add" block>
              Save lead<span class="sr-only">: {{ entry.name }}</span>
            </BaseButton>
          </div>
        </li>
      </ul>
    </section>
  </div>
</template>
