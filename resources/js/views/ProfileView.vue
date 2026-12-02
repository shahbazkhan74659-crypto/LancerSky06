<script setup>
// The owner's profile. SAMPLE DATA for now (see data/sample.js): the name, skills, bio,
// experiences and stats are made up. Only the email and the joined date are real, from the
// signed-in account. Pages that do not exist yet are inert buttons (no `to`); Edit profile
// opens /profile/edit, whose Save does nothing yet. Replace the
// sample with the profile API when the backend exists.
import { computed } from 'vue'

import BaseButton from '@/components/ui/BaseButton.vue'
import BaseChip from '@/components/ui/BaseChip.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import EmptyState from '@/components/ui/EmptyState.vue'
import PageLink from '@/components/ui/PageLink.vue'
import PageStrip from '@/components/ui/PageStrip.vue'
import SectionHead from '@/components/ui/SectionHead.vue'
import UserAvatar from '@/components/shell/UserAvatar.vue'
import { useClipboard } from '@/composables/useClipboard'
import { AVAILABILITY } from '@/data/constants'
import { sampleExperiences, sampleLeads, sampleProfile, sampleProjects } from '@/data/sample'
import { useAuthStore } from '@/stores/auth'
import { formatDate } from '@/utils/dates'
import { displayUrl, pad2 } from '@/utils/format'
import { profileCompleteness } from '@/utils/profile'

const auth = useAuthStore()
const copy = useClipboard()

const profile = computed(() => ({
  ...sampleProfile,
  email: auth.user?.email ?? '',
  joined: auth.user?.created_at ?? '',
}))

const availability = computed(
  () => AVAILABILITY.find((a) => a.id === profile.value.availability) ?? AVAILABILITY[0],
)

const leads = sampleLeads()
const stats = computed(() => [
  {
    label: 'Clients',
    icon: 'star',
    value: leads.filter((lead) => lead.status === 'won').length,
    note: 'Leads won',
    color: 'text-ink',
  },
  {
    label: 'Running',
    icon: 'autorenew',
    value: sampleProjects.length,
    note: 'Active projects',
    color: 'text-link',
  },
  {
    label: 'Completed',
    icon: 'check_box',
    value: profile.value.completedProjects,
    note: 'Delivered projects',
    color: 'text-success',
  },
  {
    label: 'Connections',
    icon: 'hub',
    value: leads.length,
    note: 'Businesses saved',
    color: 'text-ink',
  },
])
const facts = computed(() =>
  [
    { label: 'Territory focus', value: profile.value.territory },
    { label: 'Primary stack', value: profile.value.stack },
    { label: 'Billing', value: profile.value.billing },
    { label: 'Response time', value: profile.value.response, color: 'text-success' },
  ].filter((f) => f.value),
)
const latest = computed(() => sampleExperiences.slice(0, 3))
const TILES = [
  { icon: 'devices', class: 'bg-primary text-on-primary' },
  { icon: 'database', class: 'bg-accent text-on-accent' },
  { icon: 'troubleshoot', class: 'bg-highest text-ink' },
]

function share() {
  const p = profile.value
  copy(
    [p.name, `${p.headline} · ${p.city}, ${p.state}`, p.skills.join(', '), p.portfolio, p.email]
      .filter(Boolean)
      .join('\n'),
    'Profile summary copied',
  )
}
</script>

<template>
  <div class="shell flex flex-col gap-6 py-6">
    <PageStrip>
      <BaseChip tone="primary" solid>Profile</BaseChip>
      <span>Owner: {{ profile.city }}</span>
      <template #end
        ><span class="flex items-center gap-1.5 text-accent-ink"
          ><span class="size-2 bg-accent-ink" aria-hidden="true" /> Sample data</span
        ></template
      >
    </PageStrip>

    <section class="card" aria-label="Identity">
      <div
        class="flex flex-wrap items-start justify-between gap-6 border-b-2 border-line p-5 sm:p-6"
      >
        <div class="relative">
          <UserAvatar :size="168" />
          <PageLink
            :to="{ name: 'profile-edit', hash: '#photo' }"
            class="absolute -top-3 -right-3 flex size-9 items-center justify-center border-2 border-line bg-accent text-on-accent shadow-hard"
            aria-label="Edit photo"
            title="Edit photo"
          >
            <BaseIcon name="edit" :size="18" />
          </PageLink>
        </div>
        <div class="flex flex-col items-start gap-3 sm:items-end">
          <p class="flex flex-wrap gap-2">
            <BaseChip :tone="availability.tone" dot>{{ availability.badge }}</BaseChip><BaseChip>{{
              profile.workType
            }}</BaseChip>
          </p>
          <div class="grid w-full min-w-64 grid-cols-[auto_1fr] gap-3">
            <BaseButton
              icon="share"
              aria-label="Share profile: copy summary"
              title="Copy profile summary"
              @click="share"
            />
            <BaseButton variant="primary" icon="edit_square" :to="{ name: 'profile-edit' }"
              >Edit profile</BaseButton
            >
            <BaseButton class="col-start-2" icon="history_edu">Edit experience</BaseButton>
          </div>
        </div>
      </div>

      <div class="grid lg:grid-cols-12">
        <div class="min-w-0 border-line p-5 sm:p-6 lg:col-span-8 lg:border-r-2">
          <div class="flex flex-wrap items-baseline gap-x-4 gap-y-1">
            <h1 class="t-display">{{ profile.name }}</h1>
            <p class="t-label flex items-center gap-1 text-muted normal-case">
              <BaseIcon name="location_on" :size="17" /> {{ profile.city }}, {{ profile.state }}
            </p>
          </div>
          <p class="t-h3 mt-3 flex flex-wrap gap-x-3 text-link">
            <template v-for="(skill, index) in profile.skills.slice(0, 3)" :key="skill"
              ><span v-if="index" class="text-accent-ink" aria-hidden="true">•</span
              ><span>{{ skill }}</span></template
            >
          </p>
          <ul class="t-data mt-4 flex flex-wrap gap-x-8 gap-y-2 border-t-2 border-line pt-4">
            <li>
              <a
                :href="`mailto:${profile.email}`"
                class="flex items-center gap-2 break-all underline hover:text-link"
                ><BaseIcon name="mail" :size="17" /> {{ profile.email }}</a
              >
            </li>
            <li v-if="profile.portfolio">
              <a
                :href="profile.portfolio"
                target="_blank"
                rel="noopener noreferrer"
                class="flex items-center gap-2 break-all underline hover:text-link"
                ><BaseIcon name="link" :size="17" /> {{ displayUrl(profile.portfolio) }}</a
              >
            </li>
            <li v-if="profile.secondaryLink">
              <a
                :href="profile.secondaryLink"
                target="_blank"
                rel="noopener noreferrer"
                class="flex items-center gap-2 break-all underline hover:text-link"
                ><BaseIcon name="verified_user" :size="17" />
                {{ displayUrl(profile.secondaryLink) }}</a
              >
            </li>
            <li class="flex items-center gap-2">
              <BaseIcon name="calendar_today" :size="17" /> Joined
              {{ formatDate(profile.joined, { month: 'long', year: 'numeric' }) }}
            </li>
          </ul>
          <p class="t-micro mt-5 text-muted">Skills:</p>
          <ul class="mt-2 flex flex-wrap gap-2">
            <li v-for="skill in profile.skills" :key="skill">
              <BaseChip>{{ skill }}</BaseChip>
            </li>
          </ul>
        </div>
        <div class="min-w-0 p-5 max-lg:border-t-2 lg:col-span-4">
          <div class="flex items-center justify-between border-b-2 border-line pb-2">
            <h2 class="t-label flex items-center gap-2 text-sm!">
              <BaseIcon name="analytics" class="text-accent-ink" /> Stats
            </h2>
            <BaseChip>Sample</BaseChip>
          </div>
          <dl class="mt-3 grid grid-cols-2 gap-3">
            <div v-for="stat in stats" :key="stat.label" class="border-2 border-line bg-well p-3">
              <dt class="t-micro flex items-center justify-between gap-1">
                <span class="truncate">{{ stat.label }}</span
                ><BaseIcon :name="stat.icon" :size="17" class="text-accent-ink" />
              </dt>
              <dd class="font-display text-4xl font-bold" :class="stat.color">
                {{ pad2(stat.value) }}
              </dd>
              <dd class="t-micro text-muted">{{ stat.note }}</dd>
            </div>
          </dl>
          <p
            class="t-micro mt-3 flex flex-wrap justify-between gap-2 border-t-2 border-line pt-3 text-muted"
          >
            <span>Profile completeness: {{ profileCompleteness(profile) }}%</span>
            <PageLink :to="{ name: 'profile-edit' }" class="text-link underline">Update</PageLink>
          </p>
        </div>
      </div>
    </section>

    <section class="card" aria-label="Bio">
      <SectionHead icon="person" title="Bio"
        ><span class="t-micro text-muted">About</span></SectionHead
      >
      <div class="p-5">
        <p class="border-l-4 border-primary bg-well p-4 text-base whitespace-pre-line">
          {{ profile.bio || 'No bio yet.' }}
        </p>
        <dl
          v-if="facts.length"
          class="mt-4 grid grid-cols-2 gap-4 border-t-2 border-line pt-4 md:grid-cols-4"
        >
          <div v-for="fact in facts" :key="fact.label">
            <dt class="t-micro text-muted">{{ fact.label }}</dt>
            <dd class="t-label normal-case" :class="fact.color">{{ fact.value }}</dd>
          </div>
        </dl>
      </div>
    </section>

    <section class="card" aria-label="Experience">
      <SectionHead
        icon="history_edu"
        title="Experience"
        subtitle="Your best projects with businesses, and your current or previous roles."
      />
      <div class="flex flex-col gap-4 p-5">
        <article v-for="(item, index) in latest" :key="item.id" class="card p-4">
          <div class="flex flex-wrap items-start justify-between gap-3 border-b-2 border-line pb-3">
            <div class="flex min-w-0 gap-3">
              <span
                class="flex size-12 shrink-0 items-center justify-center border-2 border-line"
                :class="TILES[index % TILES.length].class"
                ><BaseIcon :name="TILES[index % TILES.length].icon" :size="24"
              /></span>
              <div class="min-w-0">
                <BaseChip v-if="item.tag" tone="primary">{{ item.tag }}</BaseChip>
                <h3 class="t-h3 mt-1">
                  {{ item.title }}
                  <span class="font-medium text-muted">— {{ item.org }} ({{ item.period }})</span>
                </h3>
              </div>
            </div>
            <span class="t-micro text-muted">Period: {{ item.period }}</span>
          </div>
          <p class="mt-3 text-sm text-muted">{{ item.description }}</p>
          <div
            class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-rule pt-3"
          >
            <p class="flex flex-wrap items-center gap-3">
              <a
                v-if="item.proofUrl"
                :href="item.proofUrl"
                target="_blank"
                rel="noopener noreferrer"
                class="t-micro flex items-center gap-1 py-1 text-link"
                >Proof of work <BaseIcon name="arrow_outward" :size="15"
              /></a>
              <!-- Certificates are private files that need the backend; the sample has none. -->
              <button
                v-if="item.certificate"
                type="button"
                class="t-micro flex items-center gap-1 py-1 text-muted hover:text-link"
              >
                <BaseIcon name="verified" :size="15" /> View certificate
              </button>
            </p>
            <span v-if="item.location" class="t-micro text-muted"
              >Location: {{ item.location }}</span
            >
          </div>
        </article>
        <EmptyState
          v-if="!latest.length"
          icon="folder_off"
          title="No experience added yet"
          message="Add projects and roles to show proof of work."
        >
          <BaseButton variant="primary">Add experience</BaseButton>
        </EmptyState>
        <BaseButton v-else class="self-center" icon-right="arrow_forward"
          >See all experience</BaseButton
        >
      </div>
    </section>

    <aside class="card flex flex-wrap items-center justify-between gap-4 p-4">
      <div class="flex items-center gap-3">
        <span class="border-2 border-line p-2"><BaseIcon name="help_center" :size="22" /></span>
        <div>
          <h2 class="t-label">Data &amp; privacy</h2>
          <p class="text-[13px] text-muted">
            Backup and privacy options will be here once the profile is saved on the server.
          </p>
        </div>
      </div>
      <div class="flex flex-wrap gap-3">
        <BaseButton variant="ghost" size="sm" icon="download">Data &amp; backup</BaseButton>
        <BaseButton variant="ghost" size="sm" icon="policy">Privacy policy</BaseButton>
      </div>
    </aside>
  </div>
</template>
