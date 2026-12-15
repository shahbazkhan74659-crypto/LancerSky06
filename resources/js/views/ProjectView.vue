<script setup>
// One project (/projects/<id>): its screenshot and facts, then the explanation read like a blog
// post, with its sections, reactions and comments beside it. The router has checked the id.
import { computed, ref } from 'vue'
import { useRouter } from 'vue-router'

import ShareMenu from '@/components/library/ShareMenu.vue'
import WorkComments from '@/components/library/WorkComments.vue'
import ProjectMenu from '@/components/projects/ProjectMenu.vue'
import BackLink from '@/components/ui/BackLink.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseChip from '@/components/ui/BaseChip.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import ConfirmDialog from '@/components/ui/ConfirmDialog.vue'
import OnThisPage from '@/components/ui/OnThisPage.vue'
import { useClipboard } from '@/composables/useClipboard'
import { useToast } from '@/composables/useToast'
import { STATUS_LOOK, WEB_PROJECT_STATUSES, WEB_PROJECT_TYPES } from '@/data/constants'
import { useProjectsStore } from '@/stores/projects'
import { formatDate } from '@/utils/dates'
import { codeToCopy, renderMarkdown } from '@/utils/markdown'

const props = defineProps({ id: { type: String, required: true } })

const store = useProjectsStore()
const router = useRouter()
const toast = useToast()
const copy = useClipboard()

const project = computed(() => store.byId(props.id))
const content = computed(() => renderMarkdown(project.value?.body))
const month = (value) => formatDate(value, { month: 'short', year: 'numeric' })

const article = ref(null)
const comments = ref(null)

function onArticleClick(event) {
  const code = codeToCopy(event)
  if (code !== null) copy(code, 'Code copied')
}

/** Run a change on the server and say so if it fails. */
async function run(change) {
  const result = await change()
  if (!result.ok) toast.error(result.error)
}

const asking = ref(false)
const deleting = ref(false)
async function confirmDelete() {
  if (deleting.value) return
  deleting.value = true
  const result = await store.remove(project.value.id)
  deleting.value = false
  if (!result.ok) return toast.error(result.error)
  asking.value = false
  await router.replace({ name: 'projects' })
  toast.success('Project deleted')
}
</script>

<template>
  <div v-if="project" class="mx-auto w-full max-w-[75rem] px-4 py-6 md:px-6">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b-2 border-line pb-4">
      <span class="t-label"
        ><BackLink :fallback="{ to: { name: 'projects' }, label: 'Projects' }"
      /></span>
      <div class="flex items-center gap-3">
        <BaseButton size="sm" icon="edit" :to="{ name: 'project-edit', params: { id } }"
          >Edit project</BaseButton
        >
        <ProjectMenu
          :project="project"
          no-edit
          @status="run(() => store.setStatus(project.id, $event))"
          @feature="run(() => store.toggleFeatured(project.id))"
          @delete="asking = true"
        />
      </div>
    </div>

    <section class="mt-8 grid gap-8 lg:grid-cols-12" aria-label="Project summary">
      <!-- The picture is cropped to the height of the facts beside it. -->
      <div
        class="relative aspect-video border-2 border-line shadow-card lg:col-span-7 lg:aspect-auto lg:min-h-[23rem]"
      >
        <img
          v-if="project.cover"
          :src="project.cover"
          :alt="`Screenshot of ${project.title}`"
          class="absolute inset-0 size-full object-cover"
        />
        <div v-else class="absolute inset-0 flex items-center justify-center bg-raised text-muted">
          <BaseIcon name="image" :size="48" label="No screenshot" />
        </div>
      </div>

      <div class="flex min-w-0 flex-col gap-4 lg:col-span-5">
        <p class="flex flex-wrap gap-2">
          <BaseChip v-if="project.featured" tone="accent" solid icon="star">Featured</BaseChip>
          <BaseChip>{{ WEB_PROJECT_TYPES[project.type] }}</BaseChip>
          <BaseChip
            :tone="STATUS_LOOK[project.status].tone"
            :icon="STATUS_LOOK[project.status].icon"
            solid
            >{{ WEB_PROJECT_STATUSES[project.status] }}</BaseChip
          >
        </p>
        <h1
          class="font-display text-[clamp(1.75rem,1.3rem+1.6vw,2.5rem)] leading-tight font-bold break-words"
        >
          {{ project.title }}
        </h1>
        <p class="text-muted">{{ project.summary }}</p>
        <p v-if="project.tags.length" class="flex flex-wrap gap-2">
          <BaseChip v-for="tag in project.tags" :key="tag">{{ tag }}</BaseChip>
        </p>
        <dl class="grid grid-cols-2 gap-4 border-t-2 border-line pt-4">
          <div>
            <dt class="t-micro text-subtle">Started</dt>
            <dd class="t-label">{{ month(project.started) }}</dd>
          </div>
          <div>
            <dt class="t-micro text-subtle">Finished</dt>
            <dd class="t-label">{{ project.ended ? month(project.ended) : 'Present' }}</dd>
          </div>
        </dl>
        <div v-if="project.liveUrl || project.sourceUrl" class="mt-auto flex flex-wrap gap-3">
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
      </div>
    </section>

    <div
      class="mt-10 flex items-start justify-between gap-12 border-t-2 border-line pt-10 max-lg:flex-col"
    >
      <div class="w-full max-w-[70ch] min-w-0">
        <article
          v-if="project.body"
          ref="article"
          class="post-prose"
          v-html="content.html"
          @click="onArticleClick"
        />
        <p v-else class="text-muted">No explanation written yet.</p>
      </div>

      <aside
        class="scroll-area flex w-[22rem] max-w-full shrink-0 flex-col gap-5 pr-2 pb-2 *:shrink-0 lg:sticky lg:top-[calc(3.25rem/var(--page-zoom,1)+1.5rem)] lg:max-h-[calc((100dvh-3.25rem)/var(--page-zoom,1)-3rem)]"
      >
        <OnThisPage :headings="content.headings" :article="article" />
        <hr v-if="content.headings.length" class="border-t-2 border-line" />
        <div class="grid grid-cols-3 gap-2">
          <BaseButton
            size="sm"
            icon="thumb_up"
            class="px-1!"
            :variant="project.liked ? 'primary' : 'neutral'"
            :aria-pressed="project.liked"
            @click="run(() => store.toggleLike(project.id))"
            >Like {{ project.likes }}</BaseButton
          >
          <BaseButton size="sm" icon="chat" class="px-1!" @click="comments.compose()"
            >Comment</BaseButton
          >
          <ShareMenu :title="project.title">
            <BaseButton size="sm" icon="share" class="px-1!">Share</BaseButton>
          </ShareMenu>
        </div>
        <WorkComments ref="comments" :thread="`project-${project.id}`" />
      </aside>
    </div>

    <ConfirmDialog
      :open="asking"
      :title="`Delete ${project.title}?`"
      message="The project, its screenshot, likes and comments are deleted. This cannot be undone."
      :busy="deleting"
      @confirm="confirmDelete"
      @cancel="asking = false"
    />
  </div>
</template>
