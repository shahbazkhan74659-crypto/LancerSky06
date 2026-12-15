<script setup>
// One project: a full-width row with its screenshot on the left, or the large Featured card
// (`featured`). The title, picture and Comment open the project's own page.
import { computed } from 'vue'
import { RouterLink } from 'vue-router'

import ShareMenu from '@/components/library/ShareMenu.vue'
import ProjectMenu from '@/components/projects/ProjectMenu.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseChip from '@/components/ui/BaseChip.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import { STATUS_LOOK, WEB_PROJECT_STATUSES, WEB_PROJECT_TYPES } from '@/data/constants'
import { useCommentsStore } from '@/stores/comments'
import { formatDate } from '@/utils/dates'

const props = defineProps({ project: { type: Object, required: true }, featured: Boolean })
const emit = defineEmits(['status', 'feature', 'like', 'delete'])

const comments = useCommentsStore()
const page = computed(() => ({ name: 'project', params: { id: props.project.id } }))
const address = computed(() => `/projects/${props.project.id}`)

const month = (value) => formatDate(value, { month: 'short', year: 'numeric' })
const period = computed(
  () =>
    `${month(props.project.started)} – ${props.project.ended ? month(props.project.ended) : 'Present'}`,
)

const action = 't-label flex items-center gap-1.5 hover:text-ink'
</script>

<template>
  <article
    class="card gap-5 p-4"
    :class="featured ? 'grid lg:grid-cols-12' : 'flex flex-col md:flex-row'"
  >
    <!-- The same click as the title, so the keyboard skips it. -->
    <RouterLink
      :to="page"
      tabindex="-1"
      :aria-label="`Open ${project.title}`"
      class="block cursor-pointer text-left hover:brightness-110"
      :class="featured ? 'lg:col-span-7' : 'shrink-0 self-start md:w-80'"
    >
      <img
        v-if="project.cover"
        :src="project.cover"
        alt=""
        class="aspect-video w-full border-2 border-line object-cover"
        :class="featured && 'h-full'"
      />
      <span
        v-else
        class="flex aspect-video w-full items-center justify-center border-2 border-line bg-raised text-muted"
        :class="featured && 'h-full'"
      >
        <BaseIcon name="image" :size="40" label="No screenshot" />
      </span>
    </RouterLink>

    <div
      class="flex min-w-0 flex-col gap-2.5"
      :class="featured ? 'lg:col-span-5' : 'flex-1'"
    >
      <div class="flex items-start justify-between gap-3">
        <div class="flex min-w-0 flex-wrap items-center gap-2">
          <h3 v-if="!featured" class="t-h3 break-words">
            <RouterLink :to="page" class="text-link hover:underline">
              {{ project.title }}
            </RouterLink>
          </h3>
          <BaseChip v-if="featured" tone="accent" solid icon="star">Featured</BaseChip>
          <BaseChip v-if="featured">{{ WEB_PROJECT_TYPES[project.type] }}</BaseChip>
          <BaseChip
            :tone="STATUS_LOOK[project.status].tone"
            :icon="STATUS_LOOK[project.status].icon"
            solid
            >{{ WEB_PROJECT_STATUSES[project.status] }}</BaseChip
          >
        </div>
        <ProjectMenu
          :project="project"
          @status="emit('status', $event)"
          @feature="emit('feature')"
          @delete="emit('delete')"
        />
      </div>

      <h3 v-if="featured" class="t-h2 break-words">
        <RouterLink :to="page" class="text-link hover:underline">
              {{ project.title }}
            </RouterLink>
      </h3>

      <p v-if="!featured" class="t-micro text-muted">
        {{ WEB_PROJECT_TYPES[project.type] }} · {{ period }}
      </p>
      <p class="text-sm text-muted" :class="featured ? 'line-clamp-3' : 'line-clamp-2'">
        {{ project.summary }}
      </p>
      <p v-if="project.tags.length" class="flex flex-wrap gap-2">
        <BaseChip v-for="tag in project.tags.slice(0, 5)" :key="tag">{{ tag }}</BaseChip>
      </p>
      <p v-if="featured" class="t-micro flex items-center gap-2 text-muted">
        <BaseIcon name="calendar_today" :size="16" /> {{ period }}
      </p>

      <div class="mt-auto flex flex-col gap-3 border-t-2 border-line pt-3">
        <div v-if="featured && (project.liveUrl || project.sourceUrl)" class="flex flex-wrap gap-3">
          <BaseButton
            v-if="project.liveUrl"
            variant="primary"
            size="sm"
            icon="open_in_new"
            :href="project.liveUrl"
            >Visit live site</BaseButton
          >
          <BaseButton v-if="project.sourceUrl" size="sm" icon="code" :href="project.sourceUrl"
            >Source code</BaseButton
          >
        </div>
        <div class="flex flex-wrap items-center justify-between gap-3 text-muted">
          <div class="flex flex-wrap gap-x-6 gap-y-2">
            <button
              type="button"
              :class="[action, project.liked && 'text-link!']"
              :aria-pressed="project.liked"
              @click="emit('like')"
            >
              <BaseIcon name="thumb_up" :size="17" /> Like ({{ project.likes }})
            </button>
            <RouterLink :to="page" :class="action">
              <BaseIcon name="chat" :size="17" /> Comment ({{
                comments.localCount(`project-${project.id}`)
              }})
            </RouterLink>
            <ShareMenu :title="project.title" :url="address">
              <button type="button" :class="action">
                <BaseIcon name="share" :size="17" /> Share
              </button>
            </ShareMenu>
          </div>
          <a
            v-if="!featured && project.liveUrl"
            :href="project.liveUrl"
            target="_blank"
            rel="noopener noreferrer"
            class="t-label flex items-center gap-1.5 text-link hover:underline"
          >
            Visit live site <BaseIcon name="open_in_new" :size="16" />
          </a>
        </div>
      </div>
    </div>
  </article>
</template>
