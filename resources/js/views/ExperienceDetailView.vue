<script setup>
// One experience, read-only (/experience/<id>-<title>). The frame is the same for every entry: the
// first card, the Entry record, "About this experience" and the bottom bar. What comes between
// depends on the type, and for Freelance on its layout. Nothing is edited here; "Delete entry"
// asks first. The town in the top strip comes from the profile.
import { computed, ref, watch } from 'vue'
import { RouterLink, useRouter } from 'vue-router'

import InternshipDetail from '@/components/experience/detail/InternshipDetail.vue'
import JobDetail from '@/components/experience/detail/JobDetail.vue'
import LogoDetail from '@/components/experience/detail/LogoDetail.vue'
import ProjectsDetail from '@/components/experience/detail/ProjectsDetail.vue'
import SeoDetail from '@/components/experience/detail/SeoDetail.vue'
import WebsiteDetail from '@/components/experience/detail/WebsiteDetail.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseChip from '@/components/ui/BaseChip.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import ConfirmDialog from '@/components/ui/ConfirmDialog.vue'
import PageStrip from '@/components/ui/PageStrip.vue'
import { useToast } from '@/composables/useToast'
import { useExperiencesStore } from '@/stores/experiences'
import { useProfileStore } from '@/stores/profile'
import { experienceId } from '@/utils/experienceAddress'
import { organisation, period, recordRows, speciality, typeLabel } from '@/utils/experience'
import { displayUrl, pad2 } from '@/utils/format'

const LAYOUTS = {
  job: JobDetail,
  internship: InternshipDetail,
  projects: ProjectsDetail,
  logo: LogoDetail,
  website: WebsiteDetail,
  seo: SeoDetail,
}

const props = defineProps({ slug: { type: String, required: true } })

const profileStore = useProfileStore()
const town = computed(() => profileStore.profile?.city ?? '')

// The router has already loaded the list and checked the id.
const store = useExperiencesStore()
const router = useRouter()
const toast = useToast()

const index = computed(() => store.items.findIndex((e) => e.id === experienceId(props.slug)))
const entry = computed(() => store.items[index.value])
const number = computed(() => pad2(index.value + 1))
const total = computed(() => pad2(store.items.length))

// An old or hand-typed title in the address is corrected.
watch(
  () => entry.value?.slug,
  (slug) => {
    if (slug && slug !== props.slug) router.replace({ name: 'experience-detail', params: { slug } })
  },
  { immediate: true },
)

const confirming = ref(false)
const deleting = ref(false)
async function confirmDelete() {
  deleting.value = true
  const result = await store.remove(entry.value.id)
  deleting.value = false
  if (!result.ok) return toast.error(result.error)
  toast.success('Experience deleted')
  router.push({ name: 'experience' })
}

const layout = computed(
  () => LAYOUTS[entry.value.type === 'freelance' ? entry.value.kind : entry.value.type],
)
const record = computed(() => recordRows(entry.value))
const line = computed(() =>
  [organisation(entry.value), speciality(entry.value)].filter(Boolean),
)

const print = () => window.print()
</script>

<template>
  <!-- Leaving the page while the router changes entries: there is nothing to show. -->
  <div v-if="entry" class="shell flex flex-col gap-6 py-6">
    <PageStrip>
      <RouterLink :to="{ name: 'experience' }" class="flex items-center gap-1 py-1 hover:text-link"
        ><BaseIcon name="arrow_back" :size="15" /> Experience</RouterLink
      >
      <span aria-hidden="true">/</span><span>Entry #{{ number }}</span>
      <template #end>
        <template v-if="town"
          ><span>{{ town }}</span
          ><span class="size-2 bg-success" aria-hidden="true"
        /></template>
      </template>
    </PageStrip>

    <!-- Masthead and the entry record -->
    <div class="grid gap-6 lg:grid-cols-12">
      <article class="card flex flex-col justify-between lg:col-span-8">
        <div class="flex flex-col gap-4 p-6">
          <div class="flex flex-wrap items-center justify-between gap-4">
            <span class="font-display text-5xl leading-none font-bold text-primary">{{
              number
            }}</span>
            <BaseChip tone="success" dot>{{ typeLabel(entry) }}</BaseChip>
          </div>
          <h1 class="t-h1 break-words">{{ entry.title }}</h1>
          <p v-if="line.length" class="flex flex-wrap items-center gap-3">
            <template v-for="(text, position) in line" :key="position">
              <span v-if="position" class="h-4 border-l-2 border-line" aria-hidden="true" />
              <span class="t-h3 break-words" :class="position ? 'text-muted' : 'text-link'">{{
                text
              }}</span>
            </template>
          </p>
          <a
            v-if="entry.link"
            :href="entry.link"
            target="_blank"
            rel="noopener noreferrer"
            class="t-data flex items-center gap-2 self-start py-1 break-all text-link underline underline-offset-4"
          >
            <BaseIcon name="link" :size="18" /> {{ displayUrl(entry.link) }}
            <BaseIcon name="open_in_new" :size="15" />
          </a>
          <p class="flex flex-wrap items-center gap-4">
            <span
              v-if="period(entry)"
              class="t-label border-2 border-line bg-accent px-2 py-1 text-on-accent"
              >{{ period(entry) }}</span
            >
            <span v-if="entry.location" class="t-label flex items-center gap-1 text-muted">
              <BaseIcon name="location_on" :size="18" class="text-primary" /> {{ entry.location }}
            </span>
          </p>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-4 border-t-2 border-line px-6 py-4">
          <div class="flex flex-wrap gap-4">
            <BaseButton
              variant="primary"
              :to="{ name: 'experience-edit', params: { slug: entry.slug } }"
              >Edit experience</BaseButton
            >
            <BaseButton @click="print">Print</BaseButton>
          </div>
          <button
            type="button"
            class="t-label px-2 py-2 text-danger hover:underline"
            @click="confirming = true"
          >
            Delete entry
          </button>
        </div>
      </article>

      <aside
        class="flex flex-col border-2 border-line bg-plinth text-plinth-ink shadow-card lg:col-span-4"
        aria-label="Entry record"
      >
        <div class="flex items-center justify-between border-b-2 border-line bg-plinth-deep px-6 py-3">
          <h2 class="t-label">Entry record</h2>
          <span class="size-2.5 bg-plinth-accent" aria-hidden="true" />
        </div>
        <dl class="flex flex-1 flex-col justify-between gap-3 p-6">
          <div
            v-for="row in record"
            :key="row.label"
            class="flex items-baseline justify-between gap-4 border-b border-white/25 pb-2 last:border-b-0 last:pb-0"
          >
            <dt class="t-micro text-plinth-muted">{{ row.label }}</dt>
            <dd class="t-h3 text-right break-words">{{ row.value }}</dd>
          </div>
        </dl>
      </aside>
    </div>

    <component :is="layout" :entry="entry" />

    <!-- The long explanation: no card, a centred reading column, any length of text. -->
    <section class="mx-auto w-full max-w-6xl py-6" aria-labelledby="experience-details">
      <h2 id="experience-details" class="t-h2 flex items-center gap-2 border-b-2 border-line pb-3">
        <span class="size-3 bg-primary" aria-hidden="true" /> About this experience
      </h2>
      <p v-if="entry.about" class="mt-5 text-base break-words whitespace-pre-line">
        {{ entry.about }}
      </p>
      <p v-else class="mt-5 text-muted">No detailed explanation added yet.</p>
    </section>

    <div
      class="flex flex-wrap items-center justify-between gap-3 border-2 border-line bg-surface px-4 py-2"
    >
      <p class="t-label">Entry {{ number }} of {{ total }}</p>
      <button type="button" class="t-label flex items-center gap-1 py-1 text-link" @click="print">
        <BaseIcon name="print" :size="15" /> Print or save as PDF
      </button>
    </div>

    <ConfirmDialog
      :open="confirming"
      :title="`Delete “${entry.title}”?`"
      message="The entry and its pictures are removed for good."
      :busy="deleting"
      @confirm="confirmDelete"
      @cancel="confirming = false"
    />
  </div>
  <div v-else class="shell py-6">
    <p v-if="store.status === 'error'" class="t-label text-danger" role="alert">
      This experience could not be loaded.
      <button type="button" class="text-link underline" @click="store.load()">Try again</button>
    </p>
  </div>
</template>
