<script setup>
// Home's "My running projects": only the projects that are in progress, each with its
// screenshot, how long it has been running, a short brief, its technologies and its reactions.
// Three rows show at once; the rest scroll inside the card. The page gives the projects (already
// filtered to the running ones) and whether they have loaded; a name or picture opens the project.
import { RouterLink } from 'vue-router'

import BaseButton from '@/components/ui/BaseButton.vue'
import BaseChip from '@/components/ui/BaseChip.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import EmptyState from '@/components/ui/EmptyState.vue'
import LoadingRegion from '@/components/ui/LoadingRegion.vue'
import SkeletonBlock from '@/components/ui/SkeletonBlock.vue'
import { WEB_PROJECT_TYPES } from '@/data/constants'
import { formatDate, runningFor } from '@/utils/dates'

defineProps({
  projects: { type: Array, required: true },
  // 'idle', 'loading', 'ready' or 'error', as in the projects store.
  status: { type: String, default: 'ready' },
})
defineEmits(['retry'])

const SHOWN_TAGS = 3
</script>

<template>
  <div class="card">
    <div class="card-head">
      <div>
        <p class="t-micro text-link">Projects</p>
        <h2 class="t-h2">My running projects</h2>
      </div>
      <div class="flex flex-col items-end gap-1">
        <p class="t-h3 text-accent-ink">{{ projects.length }} running</p>
        <RouterLink
          :to="{ name: 'projects' }"
          class="t-micro flex items-center gap-1 text-link hover:underline"
        >
          View all projects <BaseIcon name="arrow_forward" :size="14" />
        </RouterLink>
      </div>
    </div>

    <EmptyState
      v-if="status === 'error' && !projects.length"
      class="m-4"
      icon="cloud_off"
      eyebrow="Not loaded"
      title="Your projects could not be loaded"
      message="Check your connection and try again."
    >
      <BaseButton variant="primary" size="sm" @click="$emit('retry')">Try again</BaseButton>
    </EmptyState>

    <LoadingRegion
      v-else-if="!projects.length && status !== 'ready'"
      label="Loading your projects…"
      class="flex flex-col"
    >
      <div v-for="n in 4" :key="n" class="flex items-center gap-3 border-b border-line px-4 py-4">
        <SkeletonBlock class="size-10 shrink-0" />
        <div class="flex flex-1 flex-col gap-2">
          <SkeletonBlock class="h-4 w-1/2" />
          <SkeletonBlock class="h-3 w-1/3" />
        </div>
        <SkeletonBlock class="h-6 w-16" />
      </div>
    </LoadingRegion>

    <EmptyState
      v-else-if="!projects.length"
      class="m-4"
      icon="folder_open"
      title="No running projects"
      message="Projects you are working on will be listed here."
    >
      <BaseButton variant="primary" size="sm" :to="{ name: 'project-new' }">Add project</BaseButton>
    </EmptyState>

    <!-- Three rows (3 x 7.5rem) show at once; the rest scroll inside the card. -->
    <ul
      v-else
      class="scroll-area max-h-[22.5rem]"
      tabindex="0"
      role="region"
      aria-label="Running projects"
    >
      <li
        v-for="project in projects"
        :key="project.id"
        class="flex h-[7.5rem] items-center gap-4 border-b-2 border-line px-4 last:border-b-0"
      >
        <!-- The same click as the name, so the keyboard skips it. -->
        <RouterLink
          :to="{ name: 'project', params: { id: project.id } }"
          tabindex="-1"
          :aria-label="`Open ${project.title}`"
          class="hidden w-32 shrink-0 hover:brightness-110 sm:block"
        >
          <img
            v-if="project.cover"
            :src="project.cover"
            alt=""
            class="aspect-video w-full border-2 border-line object-cover"
          />
          <div
            v-else
            class="flex aspect-video w-full items-center justify-center border-2 border-line bg-raised text-muted"
          >
            <BaseIcon name="image" :size="24" label="No screenshot" />
          </div>
        </RouterLink>

        <div class="flex min-w-0 flex-1 flex-col gap-1">
          <p class="t-label truncate" :title="project.title">
            <RouterLink
              :to="{ name: 'project', params: { id: project.id } }"
              class="hover:text-link hover:underline"
              >{{ project.title }}</RouterLink
            >
          </p>
          <p class="t-micro truncate text-muted">
            {{ WEB_PROJECT_TYPES[project.type] }} · Since {{ formatDate(project.started, { month: 'short', year: 'numeric' }) }}
            · {{ runningFor(project.started) }}
          </p>
          <p class="truncate text-[13px] text-muted" :title="project.summary">
            {{ project.summary }}
          </p>
          <p v-if="project.tags.length" class="flex gap-2 overflow-hidden">
            <BaseChip v-for="tag in project.tags.slice(0, SHOWN_TAGS)" :key="tag">{{ tag }}</BaseChip>
            <span v-if="project.tags.length > SHOWN_TAGS" class="t-micro self-center text-subtle"
              >+{{ project.tags.length - SHOWN_TAGS }}</span
            >
          </p>
        </div>

        <div class="hidden shrink-0 flex-col items-end gap-2 text-muted md:flex">
          <p class="t-micro flex items-center gap-3">
            <span class="flex items-center gap-1" title="Likes">
              <BaseIcon name="thumb_up" :size="15" /> {{ project.likes }}
            </span>
            <span class="flex items-center gap-1" title="Comments">
              <BaseIcon name="chat" :size="15" /> {{ project.comments }}
            </span>
          </p>
          <a
            v-if="project.liveUrl"
            :href="project.liveUrl"
            target="_blank"
            rel="noopener noreferrer"
            class="t-micro flex items-center gap-1 text-link hover:underline"
          >
            Live site <BaseIcon name="open_in_new" :size="14" />
          </a>
        </div>
      </li>
    </ul>
  </div>
</template>
