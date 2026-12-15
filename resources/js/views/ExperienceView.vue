<script setup>
// The experience register: the signed-in user's own entries. Add opens the form page; a title
// or "View" opens the entry's detail page; "Edit" opens its form, filled; "Delete" asks first.
import {
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuPortal,
  DropdownMenuRoot,
  DropdownMenuTrigger,
} from 'reka-ui'
import { computed, ref } from 'vue'
import { RouterLink } from 'vue-router'

import PageSkeleton from '@/components/skeletons/PageSkeleton.vue'
import BackLink from '@/components/ui/BackLink.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseChip from '@/components/ui/BaseChip.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import ConfirmDialog from '@/components/ui/ConfirmDialog.vue'
import EmptyState from '@/components/ui/EmptyState.vue'
import PageLink from '@/components/ui/PageLink.vue'
import PageStrip from '@/components/ui/PageStrip.vue'
import ProgressBar from '@/components/ui/ProgressBar.vue'
import { LIMITS } from '@/data/constants'
import { useFirstLoad } from '@/composables/useFirstLoad'
import { useKeptList } from '@/composables/useKeptList'
import { useToast } from '@/composables/useToast'
import { useExperiencesStore } from '@/stores/experiences'
import { useProfileStore } from '@/stores/profile'
import { organisation, period, typeLabel } from '@/utils/experience'
import { displayUrl, pad2, plural } from '@/utils/format'

const profileStore = useProfileStore()
const store = useExperiencesStore()
// The first load of this page: nothing stored yet, so the whole page shows as a skeleton.
const loading = useFirstLoad(
  () => store.status,
  () => items.value.length > 0,
)
const toast = useToast()
store.load()
useKeptList(() => store.load())

const items = computed(() => store.items)
const isFull = computed(() => items.value.length >= LIMITS.experiencesMax)
const percent = computed(() => Math.round((items.value.length / LIMITS.experiencesMax) * 100))

// The entry waiting for "Delete" to be confirmed.
const pending = ref(null)
const deleting = ref(false)
async function confirmDelete() {
  deleting.value = true
  const result = await store.remove(pending.value.id)
  deleting.value = false
  if (!result.ok) return toast.error(result.error)
  pending.value = null
  toast.success('Experience deleted')
}
const town = computed(() => profileStore.profile?.city ?? '')
const print = () => window.print()
const menuItem =
  'flex w-full min-h-10 cursor-pointer items-center gap-2.5 px-3 t-label text-muted outline-none data-[highlighted]:bg-raised data-[highlighted]:text-ink'
</script>

<template>
  <PageSkeleton
    v-if="loading"
    label="Loading your experiences…"
    strip body="cards"
  />
  <div v-else class="shell flex flex-col gap-5 py-6">
    <PageStrip>
      <BackLink :fallback="{ to: { name: 'profile' }, label: 'Profile' }" />
      <span aria-hidden="true">/</span><span>Experience register</span>
      <template #end>
        <template v-if="town"
          ><span>{{ town }}</span
          ><span class="size-2 bg-success" aria-hidden="true"
        /></template>
      </template>
    </PageStrip>

    <div class="grid gap-5 lg:grid-cols-12">
      <div class="card flex flex-col items-start gap-4 p-5 sm:p-6 lg:col-span-8">
        <BaseChip tone="primary" icon="verified">Work record</BaseChip>
        <h1 class="t-display">Career &amp; experience index</h1>
        <p class="max-w-xl text-muted">
          Your freelance projects, client deliverables and professional credentials.
        </p>
        <div class="mt-auto w-full border-t-2 border-line pt-4">
          <BaseButton
            v-if="!isFull"
            variant="primary"
            size="lg"
            icon="add"
            :to="{ name: 'experience-new' }"
            >Add experience</BaseButton
          >
          <p v-else class="t-label text-accent-ink">
            You have reached the limit of {{ LIMITS.experiencesMax }} entries.
          </p>
        </div>
      </div>
      <div
        class="flex flex-col justify-between gap-4 bg-plinth p-5 text-plinth-ink shadow-card lg:col-span-4"
      >
        <p class="t-micro flex justify-between gap-2 border-b border-white/30 pb-2">
          <span class="text-plinth-accent">Index capacity</span
          ><span class="bg-plinth-deep px-2">Max {{ LIMITS.experiencesMax }}</span>
        </p>
        <p class="font-display">
          <span class="text-6xl font-bold">{{ pad2(items.length) }}</span>
          <span class="text-2xl text-plinth-muted">/ {{ LIMITS.experiencesMax }}</span>
        </p>
        <div>
          <p class="t-micro mb-1 flex justify-between">
            <span>Experiences added</span><span>{{ percent }}%</span>
          </p>
          <ProgressBar :value="percent" label="Experience capacity used" tone="accent" />
          <p class="mt-2 text-[13px] text-plinth-muted">
            You can add up to {{ LIMITS.experiencesMax }} experiences.
          </p>
        </div>
      </div>
    </div>

    <EmptyState
      v-if="store.status === 'error'"
      icon="cloud_off"
      eyebrow="Not loaded"
      title="Your experiences could not be loaded"
      message="Check your connection and try again."
    >
      <BaseButton variant="primary" @click="store.load()">Try again</BaseButton>
    </EmptyState>


    <EmptyState
      v-else-if="!items.length"
      icon="folder_off"
      eyebrow="0 entries"
      title="No experience added yet"
      message="Add your client projects, roles and certificates to show proof of work."
    >
      <BaseButton variant="primary" icon="add_circle" :to="{ name: 'experience-new' }"
        >Add your first experience</BaseButton
      >
    </EmptyState>

    <template v-else>
      <div
        class="t-micro flex flex-wrap justify-between gap-2 border-2 border-line bg-raised px-4 py-3"
      >
        <p class="flex gap-4">
          <span class="text-link">[Rows 01 – {{ pad2(items.length) }}]</span
          ><span>Entries register</span>
        </p>
        <span class="text-muted">Newest first</span>
      </div>
      <ol class="flex flex-col gap-5">
        <li
          v-for="(item, index) in items"
          :key="item.id"
          class="card flex flex-col gap-4 p-5 md:flex-row"
        >
          <span class="font-display text-4xl leading-none font-bold text-link md:w-20">{{
            pad2(index + 1)
          }}</span>
          <div class="min-w-0 flex-1">
            <p class="flex flex-wrap items-center gap-2">
              <BaseChip v-if="organisation(item)">{{ organisation(item) }}</BaseChip
              ><span class="t-micro text-accent-ink">{{ period(item) }}</span
              ><BaseChip tone="success">{{ typeLabel(item) }}</BaseChip>
            </p>
            <h2 class="t-h2 mt-2 normal-case!">
              <RouterLink
                :to="{ name: 'experience-detail', params: { slug: item.slug } }"
                class="text-link underline decoration-2 underline-offset-4 inline-block transition-transform hover:translate-x-1"
                >{{ item.title }}
                <BaseIcon name="arrow_forward" :size="18" class="align-middle"
              /></RouterLink>
            </h2>
            <p class="mt-1 max-w-3xl text-sm text-muted">{{ item.description }}</p>
            <p class="mt-3 flex flex-wrap items-center gap-4">
              <a
                v-if="item.link"
                :href="item.link"
                target="_blank"
                rel="noopener noreferrer"
                class="t-micro flex items-center gap-1 py-1 break-all text-link"
                ><BaseIcon name="open_in_new" :size="15" /> {{ displayUrl(item.link) }}</a
              >
              <span v-if="item.location" class="t-micro text-subtle">{{ item.location }}</span>
            </p>
          </div>
          <div class="self-end md:self-start">
            <DropdownMenuRoot :modal="false">
              <DropdownMenuTrigger
                class="flex size-9 items-center justify-center border-2 border-line bg-raised shadow-hard hover:bg-highest"
                :aria-label="`Actions for ${item.title}`"
              >
                <BaseIcon name="more_vert" :size="18" />
              </DropdownMenuTrigger>
              <DropdownMenuPortal>
                <DropdownMenuContent
                  align="end"
                  :side-offset="6"
                  class="z-[1050] w-40 border-2 border-line bg-surface shadow-modal"
                >
                  <DropdownMenuItem as-child>
                    <PageLink
                      :to="{ name: 'experience-detail', params: { slug: item.slug } }"
                      :class="menuItem"
                    >
                      <BaseIcon name="visibility" :size="18" /> View
                    </PageLink>
                  </DropdownMenuItem>
                  <DropdownMenuItem as-child>
                    <PageLink
                      :to="{ name: 'experience-edit', params: { slug: item.slug } }"
                      :class="menuItem"
                    >
                      <BaseIcon name="edit" :size="18" /> Edit
                    </PageLink>
                  </DropdownMenuItem>
                  <DropdownMenuItem :class="[menuItem, 'text-danger!']" @select="pending = item">
                    <BaseIcon name="delete" :size="18" /> Delete
                  </DropdownMenuItem>
                </DropdownMenuContent>
              </DropdownMenuPortal>
            </DropdownMenuRoot>
          </div>
        </li>
      </ol>
      <div
        class="t-micro flex flex-wrap items-center justify-between gap-3 border-2 border-line px-4 py-3"
      >
        <p class="flex items-center gap-2">
          <BaseIcon name="check_circle" :size="17" class="text-success" />
          {{ plural(items.length, 'entry', 'entries') }}
        </p>
        <button type="button" class="t-micro flex items-center gap-1 py-1 text-link" @click="print">
          <BaseIcon name="print" :size="15" /> Print or save as PDF
        </button>
      </div>
    </template>

    <ConfirmDialog
      :open="Boolean(pending)"
      :title="`Delete “${pending?.title ?? ''}”?`"
      message="The entry and its pictures are removed for good."
      :busy="deleting"
      @confirm="confirmDelete"
      @cancel="pending = null"
    />
  </div>
</template>
