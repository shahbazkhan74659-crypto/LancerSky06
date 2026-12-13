<script setup>
// One work (/library/<id>): the work large with its details beside it, then other work to
// look at beside the comments. The router has checked that the id exists.
import { computed, ref } from 'vue'
import { RouterLink } from 'vue-router'

import ShareMenu from '@/components/library/ShareMenu.vue'
import WorkComments from '@/components/library/WorkComments.vue'
import WorkMedia from '@/components/library/WorkMedia.vue'
import UserAvatar from '@/components/shell/UserAvatar.vue'
import BackLink from '@/components/ui/BackLink.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseChip from '@/components/ui/BaseChip.vue'
import PageStrip from '@/components/ui/PageStrip.vue'
import SectionHead from '@/components/ui/SectionHead.vue'
import { WORK_TYPES } from '@/data/constants'
import { useToast } from '@/composables/useToast'
import { useCommentsStore } from '@/stores/comments'
import { useLibraryStore } from '@/stores/library'
import { useProfileStore } from '@/stores/profile'
import { formatDate } from '@/utils/dates'

const MORE = 6

const props = defineProps({ id: { type: String, required: true } })

const store = useLibraryStore()
const profile = useProfileStore()

const work = computed(() => store.byId(props.id))

const comments = ref(null)

const feedback = useCommentsStore()
const toast = useToast()
const thread = computed(() => `work-${props.id}`)
const likes = computed(() => feedback.threads[thread.value])
async function like() {
  const result = await feedback.toggleLike(thread.value)
  if (!result.ok) toast.error(result.error)
}

// The same type first, then the newest.
const more = computed(() =>
  store.items
    .filter((other) => other.id !== work.value.id)
    .sort(
      (a, b) =>
        (b.type === work.value.type) - (a.type === work.value.type) || b.date.localeCompare(a.date),
    )
    .slice(0, MORE),
)
</script>

<template>
  <div v-if="work" class="shell flex flex-col gap-6 py-6">
    <PageStrip>
      <BackLink :fallback="{ to: { name: 'library' }, label: 'Library' }" />
      <span aria-hidden="true">/</span><span class="truncate">{{ work.title }}</span>
      <template #end>
        <RouterLink
          :to="{ name: 'work-edit', params: { id: work.id } }"
          class="t-micro py-1 text-link underline"
          >Edit work</RouterLink
        >
      </template>
    </PageStrip>

    <div class="grid gap-6 lg:grid-cols-12">
      <div class="card flex flex-col lg:col-span-8">
        <WorkMedia :work="work" whole class="aspect-video flex-1" />
      </div>

      <aside class="card flex flex-col justify-between gap-6 p-6 lg:col-span-4">
        <div class="flex flex-col gap-4">
          <p class="flex flex-wrap gap-2">
            <BaseChip>{{ WORK_TYPES[work.type] }}</BaseChip>
            <BaseChip v-if="work.scope === 'personal'" tone="accent" solid>Personal</BaseChip>
            <BaseChip v-else tone="primary">Client</BaseChip>
          </p>
          <h1 class="t-h1 break-words">{{ work.title }}</h1>
          <p class="break-words text-muted">{{ work.tagline }}</p>
          <p class="t-label text-subtle">Added {{ formatDate(work.date) }}</p>
          <div class="flex items-center gap-3 border-t border-rule pt-4">
            <UserAvatar :size="36" />
            <p class="min-w-0">
              <span class="t-h3 block truncate text-base!">{{ profile.profile?.name || '-' }}</span>
              <span class="text-xs text-subtle">Owner</span>
            </p>
          </div>
        </div>

        <div class="grid grid-cols-3 gap-2 border-t border-rule pt-4">
          <BaseButton
            size="sm"
            icon="thumb_up"
            :variant="likes?.liked ? 'primary' : 'neutral'"
            :aria-pressed="!!likes?.liked"
            @click="like"
            >Like {{ likes?.likes ?? 0 }}</BaseButton
          >
          <BaseButton size="sm" @click="comments.compose()">Comment</BaseButton>
          <ShareMenu :title="work.title">
            <BaseButton size="sm" icon="share">Share</BaseButton>
          </ShareMenu>
        </div>
      </aside>
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
      <aside class="card self-start lg:col-span-8" aria-labelledby="more-work">
        <SectionHead id="more-work" title="More work" />
        <ul class="divide-y divide-rule">
          <li v-for="other in more" :key="other.id">
            <RouterLink
              :to="{ name: 'work', params: { id: other.id } }"
              class="flex items-center gap-4 px-5 py-4 hover:bg-raised"
            >
              <WorkMedia :work="other" small class="aspect-[16/10] w-28 shrink-0 border border-line" />
              <span class="min-w-0">
                <span class="t-h3 line-clamp-2 text-base!">{{ other.title }}</span>
                <span class="t-micro text-subtle"
                  >{{ WORK_TYPES[other.type] }} ·
                  {{ other.scope === 'personal' ? 'Personal' : 'Client' }}</span
                >
              </span>
            </RouterLink>
          </li>
        </ul>
        <div class="flex justify-center border-t border-rule p-4">
          <RouterLink :to="{ name: 'library' }" class="t-label text-link hover:underline"
            >Back to Library</RouterLink
          >
        </div>
      </aside>

      <!-- As tall as "More work" beside it, and scrolling on its own. -->
      <div class="relative min-w-0 lg:col-span-4">
        <WorkComments
          ref="comments"
          :thread="`work-${work.id}`"
          class="scroll-area pr-2 max-lg:max-h-96 lg:absolute lg:inset-0"
          tabindex="0"
        />
      </div>
    </div>
  </div>
</template>
