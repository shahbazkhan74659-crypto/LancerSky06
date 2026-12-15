<script setup>
// The owner's profile, read from the database (GET /api/profile through the profile store).
// The email and the joined date come from the signed-in account. The Running and Completed
// Stats tiles count the real projects; Clients and Connections show 00 until they are counted. The Experience card shows the up to 3
// experiences chosen on Edit profile (from the experiences store). Pages that do not exist yet are inert buttons (no `to`).
import { storeToRefs } from 'pinia'
import { computed, onMounted } from 'vue'

import ProfilePageSkeleton from '@/components/skeletons/ProfilePageSkeleton.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseChip from '@/components/ui/BaseChip.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import EmptyState from '@/components/ui/EmptyState.vue'
import PageLink from '@/components/ui/PageLink.vue'
import PageStrip from '@/components/ui/PageStrip.vue'
import SectionHead from '@/components/ui/SectionHead.vue'
import LoadingRegion from '@/components/ui/LoadingRegion.vue'
import SkeletonBlock from '@/components/ui/SkeletonBlock.vue'
import UserAvatar from '@/components/shell/UserAvatar.vue'
import { useClipboard } from '@/composables/useClipboard'
import { AVAILABILITY } from '@/data/constants'
import { useAuthStore } from '@/stores/auth'
import { useExperiencesStore } from '@/stores/experiences'
import { useProfileStore } from '@/stores/profile'
import { useProjectsStore } from '@/stores/projects'
import { formatDate } from '@/utils/dates'
import { organisation, period, typeLabel } from '@/utils/experience'
import { displayUrl, pad2 } from '@/utils/format'
import { profileCompleteness } from '@/utils/profile'

const auth = useAuthStore()
const store = useProfileStore()
const experiences = useExperiencesStore()
const projects = useProjectsStore()
const { status } = storeToRefs(store)
// The page reads the profile, the experiences and the projects (the stat tiles). Until each has
// arrived the first time (or failed), the whole page is a skeleton, so no tile shows a zero.
const loadingProfile = computed(() =>
  [
    [store.profile !== null, status.value],
    [experiences.items.length > 0, experiences.status],
    [projects.items.length > 0, projects.status],
  ].some(([hasData, state]) => !hasData && (state === 'idle' || state === 'loading')),
)
const copy = useClipboard()

// With no profile row the whole page still shows, with "-" and "Nothing to show yet" where
// the profile would be. The email and the joined date come from the account and stay real.
const NO_PROFILE = {
  name: '',
  city: '',
  state: '',
  availability: '',
  workType: '',
  portfolio: '',
  bio: '',
  territory: '',
  stack: '',
  billing: '',
  response: '',
  skills: [],
  primarySkills: [],
  photo: '',
}
const hasProfile = computed(() => store.profile !== null)
const profile = computed(() => ({
  ...(store.profile ?? NO_PROFILE),
  email: auth.user?.email ?? '',
  joined: auth.user?.created_at ?? '',
}))

const availability = computed(
  () => AVAILABILITY.find((a) => a.id === profile.value?.availability) ?? AVAILABILITY[0],
)

// Running and Completed are counted from the owner's projects (in progress, and live or shipped;
// archived ones are in neither). Clients and Connections are honestly 0 until they are counted.
const countOf = (status) => projects.items.filter((project) => project.status === status).length
const stats = computed(() => [
  { label: 'Clients', icon: 'star', value: 0, note: 'Leads won', color: 'text-ink' },
  { label: 'Running', icon: 'autorenew', value: countOf('progress'), note: 'Active projects', color: 'text-link' },
  {
    label: 'Completed',
    icon: 'check_box',
    value: countOf('live'),
    note: 'Delivered projects',
    color: 'text-success',
  },
  { label: 'Connections', icon: 'hub', value: 0, note: 'Businesses saved', color: 'text-ink' },
])
const facts = computed(() =>
  [
    { label: 'Territory focus', value: profile.value.territory },
    { label: 'Primary stack', value: profile.value.stack },
    { label: 'Billing', value: profile.value.billing },
    { label: 'Response time', value: profile.value.response, color: 'text-success' },
  ].filter((f) => f.value),
)

function share() {
  if (!hasProfile.value) return
  const p = profile.value
  copy(
    [p.name, `${p.city}, ${p.state}`, p.skills.join(', '), p.portfolio, p.email]
      .filter(Boolean)
      .join('\n'),
    'Profile summary copied',
  )
}

onMounted(() => {
  store.load()
  experiences.load()
  projects.load()
})
</script>

<template>
  <ProfilePageSkeleton v-if="loadingProfile" />
  <div v-else class="shell flex flex-col gap-6 py-6">
    <PageStrip>
      <BaseChip tone="primary" solid>Profile</BaseChip>
      <span v-if="hasProfile">Owner: {{ profile.city }}</span>
      <template #end
        ><span v-if="status === 'ready' && !hasProfile" class="text-accent-ink"
          >No profile yet</span
        ></template
      >
    </PageStrip>

    <!-- The whole page is a skeleton until the profile arrives (see loadingProfile). -->
    <EmptyState
      v-if="status === 'error'"
      icon="warning"
      title="Could not load your profile"
      message="Check your connection and try again."
    >
      <BaseButton variant="primary" icon="sync" @click="store.load()">Try again</BaseButton>
    </EmptyState>

    <template v-else>
      <section class="card" aria-label="Identity">
        <div
          class="flex flex-wrap items-start justify-between gap-6 border-b-2 border-line p-5 sm:p-6"
        >
          <div class="relative">
            <UserAvatar :size="168" :name="profile.name" :photo="profile.photo" />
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
              <BaseChip v-if="!hasProfile">-</BaseChip>
              <template v-else
                ><BaseChip :tone="availability.tone" dot>{{ availability.badge }}</BaseChip
                ><BaseChip v-if="profile.workType">{{ profile.workType }}</BaseChip></template
              >
            </p>
            <div class="grid w-full min-w-64 grid-cols-[auto_1fr] gap-3">
              <BaseButton
                icon="share"
                aria-label="Share profile: copy summary"
                title="Copy profile summary"
                :disabled="!hasProfile"
                @click="share"
              />
              <BaseButton variant="primary" icon="edit_square" :to="{ name: 'profile-edit' }"
                >Edit profile</BaseButton
              >
              <BaseButton class="col-start-2" icon="history_edu" :to="{ name: 'experience' }"
                >Edit experience</BaseButton
              >
            </div>
          </div>
        </div>

        <div class="grid lg:grid-cols-12">
          <div class="min-w-0 border-line p-5 sm:p-6 lg:col-span-8 lg:border-r-2">
            <div class="flex flex-wrap items-baseline gap-x-4 gap-y-1">
              <h1 class="t-display">{{ hasProfile ? profile.name : '-' }}</h1>
              <p class="t-label flex items-center gap-1 text-muted normal-case">
                <BaseIcon name="location_on" :size="17" />
                {{ hasProfile ? `${profile.city}, ${profile.state}` : '-' }}
              </p>
            </div>
            <p v-if="!hasProfile" class="t-h3 mt-3 text-muted">-</p>
            <p
              v-else-if="profile.primarySkills.length"
              class="t-h3 mt-3 flex flex-wrap gap-x-3 text-link"
            >
              <template v-for="(skill, index) in profile.primarySkills" :key="skill"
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
              <li class="flex items-center gap-2">
                <BaseIcon name="calendar_today" :size="17" /> Joined
                {{ formatDate(profile.joined, { month: 'long', year: 'numeric' }) }}
              </li>
            </ul>
            <template v-if="profile.skills.length || !hasProfile">
              <p class="t-micro mt-5 text-muted">Skills:</p>
              <p v-if="!hasProfile" class="mt-2 text-muted">-</p>
              <ul v-else class="mt-2 flex flex-wrap gap-2">
                <li v-for="skill in profile.skills" :key="skill">
                  <BaseChip>{{ skill }}</BaseChip>
                </li>
              </ul>
            </template>
          </div>
          <div class="min-w-0 p-5 max-lg:border-t-2 lg:col-span-4">
            <div class="flex items-center justify-between border-b-2 border-line pb-2">
              <h2 class="t-label flex items-center gap-2 text-sm!">
                <BaseIcon name="analytics" class="text-accent-ink" /> Stats
              </h2>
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
        <p v-if="!hasProfile" class="px-5 py-12 text-center text-muted">Nothing to show yet.</p>
        <div v-else class="p-5">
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
          ><BaseButton v-if="experiences.shownOnProfile.length" size="sm" :to="{ name: 'experience' }"
            >See all</BaseButton
          ></SectionHead
        >
        <ul
          v-if="experiences.shownOnProfile.length"
          class="grid gap-4 p-5 md:grid-cols-3"
        >
          <li
            v-for="item in experiences.shownOnProfile"
            :key="item.id"
            class="flex min-w-0 flex-col gap-2 border-2 border-line bg-well p-4"
          >
            <p class="flex flex-wrap items-center gap-2">
              <BaseChip tone="success">{{ typeLabel(item) }}</BaseChip
              ><span class="t-micro text-accent-ink">{{ period(item) }}</span>
            </p>
            <h3 class="t-label text-base normal-case">
              <PageLink
                :to="{ name: 'experience-detail', params: { slug: item.slug } }"
                class="text-link underline decoration-2 underline-offset-4"
                >{{ item.title }}</PageLink
              >
            </h3>
            <p v-if="organisation(item)" class="t-micro text-muted">{{ organisation(item) }}</p>
            <p class="text-sm text-muted">{{ item.description }}</p>
          </li>
        </ul>
        <p
          v-else-if="experiences.status === 'ready'"
          class="px-5 py-12 text-center text-muted"
        >
          No primary experience selected yet.
        </p>
        <p v-else-if="experiences.status === 'error'" class="px-5 py-12 text-center text-muted">
          Your experiences could not be loaded.
        </p>
        <LoadingRegion v-else label="Loading your experiences…" class="flex flex-col">
          <div v-for="n in 3" :key="n" class="flex flex-col gap-2 border-b border-line px-5 py-5">
            <SkeletonBlock class="h-4 w-1/2" />
            <SkeletonBlock class="h-3 w-1/3" />
            <SkeletonBlock class="h-3 w-full" />
          </div>
        </LoadingRegion>
      </section>

      <aside class="card flex flex-wrap items-center justify-between gap-4 p-4">
        <div class="flex items-center gap-3">
          <span class="border-2 border-line p-2"><BaseIcon name="help_center" :size="22" /></span>
          <div>
            <h2 class="t-label">Data &amp; privacy</h2>
            <p class="text-[13px] text-muted">
              Backup and privacy options are not built yet.
            </p>
          </div>
        </div>
        <div class="flex flex-wrap gap-3">
          <BaseButton variant="ghost" size="sm" icon="download">Data &amp; backup</BaseButton>
          <BaseButton variant="ghost" size="sm" icon="policy">Privacy policy</BaseButton>
        </div>
      </aside>
    </template>
  </div>
</template>
