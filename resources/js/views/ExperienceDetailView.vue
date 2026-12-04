<script setup>
// One experience, read-only (/experience/<name>). Frontend only: the entries are sample data
// (data/sample.js). Print works, Edit opens the one sample edit page (first entry only), and
// Delete, View full size and Download do nothing until the backend exists. Nothing is edited on
// this page. The town in the top strip comes from the real profile.
import { computed } from 'vue'
import { RouterLink } from 'vue-router'

import BaseButton from '@/components/ui/BaseButton.vue'
import BaseChip from '@/components/ui/BaseChip.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import PageStrip from '@/components/ui/PageStrip.vue'
import { sampleExperiences } from '@/data/sample'
import { useProfileStore } from '@/stores/profile'
import { formatBytes, pad2 } from '@/utils/format'

const props = defineProps({ slug: { type: String, required: true } })

const profileStore = useProfileStore()
const town = computed(() => profileStore.profile?.city ?? '')

const index = computed(() => sampleExperiences.findIndex((e) => e.slug === props.slug))
const entry = computed(() => sampleExperiences[index.value])
const number = computed(() => pad2(index.value + 1))
const total = pad2(sampleExperiences.length)

// What this entry has attached. Facts already in the first card are not repeated.
const record = computed(() => [
  { label: 'Proof link', added: Boolean(entry.value.proofUrl) },
  { label: 'Certificate', added: Boolean(entry.value.certificate) },
  // No screenshot is stored yet.
  { label: 'Screenshot', added: false },
  { label: 'Detailed write-up', added: Boolean(entry.value.details) },
])

const print = () => window.print()
</script>

<template>
  <div class="shell flex flex-col gap-6 py-6">
    <PageStrip>
      <RouterLink :to="{ name: 'experience' }" class="flex items-center gap-1 py-1 hover:text-link"
        ><BaseIcon name="arrow_back" :size="15" /> Experience</RouterLink
      >
      <span aria-hidden="true">/</span><span>Entry #{{ number }}</span>
      <template #end>
        <BaseChip tone="accent">Sample data</BaseChip>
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
            <p class="flex flex-wrap items-center gap-2">
              <BaseChip>{{ entry.org }}</BaseChip>
              <BaseChip tone="success" dot>{{ entry.tag }}</BaseChip>
            </p>
          </div>
          <h1 class="t-h1 break-words">{{ entry.title }}</h1>
          <a
            v-if="entry.proofUrl"
            :href="entry.proofUrl"
            target="_blank"
            rel="noopener noreferrer"
            class="t-data flex items-center gap-2 self-start py-1 break-all text-link underline underline-offset-4"
          >
            <BaseIcon name="link" :size="18" /> {{ entry.proofUrl }}
            <BaseIcon name="open_in_new" :size="15" />
          </a>
          <p class="flex flex-wrap items-center gap-4">
            <span class="t-label border-2 border-line bg-accent px-2 py-1 text-on-accent">{{
              entry.period
            }}</span>
            <span class="t-label flex items-center gap-1 text-muted">
              <BaseIcon name="location_on" :size="18" class="text-primary" /> {{ entry.location }}
            </span>
          </p>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-4 border-t-2 border-line px-6 py-4">
          <div class="flex flex-wrap gap-4">
            <!-- Only the first entry has a sample edit page. -->
            <BaseButton
              variant="primary"
              :to="entry.id === 'exp-ledger' ? { name: 'experience-edit' } : null"
              >Edit experience</BaseButton
            >
            <BaseButton @click="print">Print</BaseButton>
          </div>
          <button type="button" class="t-label px-2 py-2 text-danger hover:underline">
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
            <dd class="t-h3 text-right" :class="row.added ? 'text-plinth-accent' : 'text-plinth-muted'">
              {{ row.added ? 'Added' : 'Not added' }}
            </dd>
          </div>
        </dl>
      </aside>
    </div>

    <!-- The same 8 + 4 columns as above, so Certificate sits under the Entry record. -->
    <!-- The same 8 + 4 columns as above; both cards are equally tall, never under 28rem. -->
    <div class="grid gap-6 lg:grid-cols-12 lg:grid-rows-[minmax(28rem,auto)]">
        <section class="card flex flex-col lg:col-span-8" aria-label="Screenshot">
          <div class="card-head">
            <h2 class="t-label">Screenshot</h2>
          </div>
          <!-- This page only shows: there is no stored screenshot yet. -->
          <div class="flex flex-1 p-6">
            <div
              class="flex min-h-56 flex-1 flex-col items-center justify-center gap-3 border-2 border-dashed border-line bg-well p-6 text-center"
            >
              <BaseIcon name="image" :size="48" class="text-subtle" />
              <p class="t-h3 uppercase">No image available</p>
              <p class="text-sm text-muted">No screenshot has been added to this experience.</p>
            </div>
          </div>
        </section>

        <section class="card lg:col-span-4" aria-label="Certificate">
          <div class="card-head">
            <h2 class="t-label">Certificate</h2>
            <BaseChip>Private document</BaseChip>
          </div>
          <template v-if="entry.certificate">
            <div class="flex flex-col gap-4 p-6">
              <!-- A drawn stand-in: there is no stored certificate image yet. -->
              <div class="border-2 border-line bg-well p-2">
                <div
                  class="flex aspect-video flex-col items-center justify-center gap-3 border-2 border-line bg-raised p-4 text-center"
                  role="img"
                  aria-label="Sample certificate placeholder"
                >
                  <BaseIcon name="verified" :size="48" class="text-link" />
                  <p class="t-h2">Sample certificate</p>
                  <p class="t-micro text-muted">{{ entry.org }}</p>
                </div>
              </div>
              <div class="flex flex-wrap items-center justify-between gap-4">
                <p class="min-w-0">
                  <span class="t-h3 block break-all">{{ entry.certificate.name }}</span>
                  <span class="t-micro text-subtle"
                    >{{ formatBytes(entry.certificate.size) }} · JPG image</span
                  >
                </p>
                <div class="flex flex-wrap gap-4">
                  <BaseButton icon="visibility">View full size</BaseButton>
                  <BaseButton icon="download">Download</BaseButton>
                </div>
              </div>
            </div>
            <p class="flex items-center gap-2 border-t-2 border-line bg-well px-6 py-3 text-sm text-muted">
              <BaseIcon name="lock" :size="16" /> Only you can see this certificate.
            </p>
          </template>
          <div v-else class="p-6">
            <div class="flex flex-col items-start gap-4 border-2 border-dashed border-line bg-well p-6">
              <p class="text-muted">No certificate added</p>
              <BaseButton>Add in edit</BaseButton>
            </div>
          </div>
        </section>
    </div>

    <!-- The long explanation: no card, a centred reading column, any length of text. -->
    <section class="mx-auto w-full max-w-6xl py-6" aria-labelledby="experience-details">
      <h2 id="experience-details" class="t-h2 flex items-center gap-2 border-b-2 border-line pb-3">
        <span class="size-3 bg-primary" aria-hidden="true" /> About this experience
      </h2>
      <p v-if="entry.details" class="mt-5 text-base break-words whitespace-pre-line">
        {{ entry.details }}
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
  </div>
</template>
