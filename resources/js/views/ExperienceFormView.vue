<script setup>
// Add an experience (/experience/new) and edit one (a fixed sample address for now, see the
// router). Frontend only: the form and the live preview work, but "Save experience" and
// "Delete entry" do nothing, and nothing is validated, uploaded or stored, because there is
// no experiences table or API yet. Edit mode starts from the sample entry named by `id`.
import { computed, reactive, ref, watch } from 'vue'
import { RouterLink } from 'vue-router'

import BaseButton from '@/components/ui/BaseButton.vue'
import BaseChip from '@/components/ui/BaseChip.vue'
import BaseField from '@/components/ui/BaseField.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import FileDrop from '@/components/ui/FileDrop.vue'
import PageStrip from '@/components/ui/PageStrip.vue'
import { LIMITS } from '@/data/constants'
import { sampleExperiences } from '@/data/sample'
import { useProfileStore } from '@/stores/profile'
import { IMAGE_TYPES } from '@/utils/files'
import { formatBytes, pad2 } from '@/utils/format'

const props = defineProps({ id: { type: String, default: '' } })

const profileStore = useProfileStore()
const author = computed(() => profileStore.profile?.name || '-')

const number = computed(() => pad2(sampleExperiences.findIndex((e) => e.id === props.id) + 1))

/** The form's starting values: the entry being edited, or blank when adding. */
function initial() {
  const source = sampleExperiences.find((e) => e.id === props.id)
  return {
    title: source?.title ?? '',
    org: source?.org ?? '',
    period: source?.period ?? '',
    tag: source?.tag ?? '',
    location: source?.location ?? '',
    description: source?.description ?? '',
    proofUrl: source?.proofUrl ?? '',
  }
}
const form = reactive(initial())
// The chosen file stays in the page; only its name and size are shown.
const certificate = ref(null)

const evidence = computed(() => [form.proofUrl, certificate.value].filter(Boolean).length)

function revert() {
  Object.assign(form, initial())
  certificate.value = null
}

// Vue reuses this component when moving between editing and adding.
watch(() => props.id, revert)
</script>

<template>
  <div class="shell flex flex-col gap-6 py-6">
    <PageStrip>
      <RouterLink :to="{ name: 'experience' }" class="flex items-center gap-1 py-1 hover:text-link"
        ><BaseIcon name="arrow_back" :size="15" /> Experience</RouterLink
      >
      <span aria-hidden="true">/</span
      ><span class="text-success">{{ id ? 'Editing entry' : 'New entry' }}</span>
      <template v-if="id" #end>
        <BaseChip tone="accent">Sample data</BaseChip>
        <RouterLink :to="{ name: 'experience-new' }" class="t-micro py-1 text-link underline"
          >+ Add blank entry</RouterLink
        >
      </template>
    </PageStrip>

    <div class="grid items-start gap-6 lg:grid-cols-12">
      <form class="card lg:col-span-7" novalidate @submit.prevent>
        <div
          class="flex flex-wrap items-center justify-between gap-4 border-b-2 border-line bg-raised p-5"
        >
          <div class="min-w-0">
            <p class="t-micro flex items-center gap-1.5 text-link">
              <BaseIcon name="assignment" :size="15" /> Experience form
            </p>
            <h1 class="t-h1">{{ id ? `Edit experience #${number}` : 'Add experience' }}</h1>
            <p class="text-sm text-muted">Record a client project or role.</p>
          </div>
          <p class="border-l-2 border-line pl-4 text-right">
            <span class="t-micro block text-muted">Recorded by</span>
            <span class="t-micro text-accent-ink">{{ author }}</span>
          </p>
        </div>
        <div class="grid gap-5 p-5 md:grid-cols-2">
          <BaseField
            v-model="form.title"
            class="md:col-span-2"
            label="Project or role name"
            required
            counter
            :maxlength="LIMITS.experienceTitle"
            placeholder="e.g. Full-stack lead"
          />
          <BaseField
            v-model="form.org"
            label="Organisation or client"
            icon="corporate_fare"
            maxlength="80"
            required
            placeholder="e.g. Silvassa Synthetics"
          />
          <BaseField
            v-model="form.period"
            label="Timeframe"
            icon="date_range"
            maxlength="30"
            required
            placeholder="e.g. 2024 – Present"
          />
          <BaseField v-model="form.tag" label="Type" maxlength="30" placeholder="e.g. Commerce" />
          <BaseField
            v-model="form.location"
            label="Location"
            maxlength="40"
            placeholder="e.g. Silvassa"
          />
          <BaseField
            v-model="form.description"
            class="md:col-span-2"
            label="Description"
            as="textarea"
            rows="6"
            required
            counter
            :maxlength="LIMITS.description"
            hint="Deliverables, technology and measurable results."
          />
          <BaseField
            v-model="form.proofUrl"
            class="md:col-span-2"
            label="Proof of work link"
            type="url"
            icon="link"
            placeholder="https://"
          />

          <div class="flex flex-col gap-3 md:col-span-2">
            <p class="flex flex-wrap items-center justify-between gap-2">
              <span class="t-label flex items-center gap-1.5"
                ><BaseIcon name="verified" :size="17" class="text-success" /> Certificate</span
              ><BaseChip tone="success">Private document</BaseChip>
            </p>
            <FileDrop
              label="Drop or select a certificate"
              hint="JPG or PNG up to 2 MB"
              :types="IMAGE_TYPES"
              @select="certificate = $event"
            />
            <div v-if="certificate" class="card flex flex-wrap items-center gap-3 p-3">
              <span class="bg-plinth p-2 text-plinth-ink"><BaseIcon name="description" /></span>
              <p class="min-w-0 flex-1">
                <span class="t-label block break-all normal-case">{{ certificate.name }}</span
                ><span class="t-micro text-muted">{{ formatBytes(certificate.size) }}</span>
              </p>
              <BaseButton variant="danger" size="sm" @click="certificate = null">Remove</BaseButton>
            </div>
            <p class="flex gap-2 border-l-4 border-primary bg-well p-3 text-[13px] text-muted">
              <BaseIcon name="lock" :size="16" /> Nothing is saved yet. Certificates will be private.
            </p>
          </div>

          <div
            class="flex flex-wrap items-center justify-between gap-3 border-t-2 border-line pt-5 md:col-span-2"
          >
            <!-- Saving and deleting need the backend; those buttons do nothing until then. -->
            <div class="flex flex-wrap gap-3">
              <BaseButton variant="primary" size="lg" icon="save">Save experience</BaseButton>
              <BaseButton size="lg" :to="{ name: 'experience' }">Cancel</BaseButton>
              <BaseButton variant="ghost" size="lg" icon="undo" @click="revert">Revert</BaseButton>
            </div>
            <button v-if="id" type="button" class="t-micro py-2 text-danger underline">
              Delete entry
            </button>
          </div>
        </div>
      </form>

      <aside class="flex min-w-0 flex-col gap-4 lg:sticky lg:top-20 lg:col-span-5">
        <div class="card flex items-center justify-between gap-2 p-3">
          <h2 class="t-label flex items-center gap-2">
            <span class="size-2.5 bg-accent" /> Live preview
          </h2>
          <BaseChip>As shown on your profile</BaseChip>
        </div>
        <article class="card">
          <div class="flex items-center justify-between gap-3 border-b-2 border-line bg-raised p-4">
            <p class="flex items-center gap-3">
              <span class="t-h3 border-2 border-line px-2 text-link">{{ id ? number : '++' }}</span
              ><span class="t-micro text-muted">Work record</span>
            </p>
            <BaseChip v-if="form.tag" tone="accent" solid>{{ form.tag }}</BaseChip>
          </div>
          <div class="p-5">
            <h3 class="t-h2 break-words">{{ form.title || 'Untitled experience' }}</h3>
            <p class="mt-2 flex flex-wrap items-center gap-2">
              <span class="t-label text-link normal-case">{{ form.org || 'Client name' }}</span
              ><BaseChip>{{ form.period || 'Timeframe' }}</BaseChip>
            </p>
            <div class="mt-4 border-t-2 border-line pt-3">
              <p class="t-micro text-muted">Deliverables</p>
              <p class="text-sm break-words whitespace-pre-line">
                {{ form.description || 'Your description appears here.' }}
              </p>
            </div>
            <dl class="mt-4 grid grid-cols-2 gap-3 border-2 border-line bg-well p-3">
              <div class="min-w-0">
                <dt class="t-micro text-muted">Location</dt>
                <dd class="t-label break-words">{{ form.location || 'Not set' }}</dd>
              </div>
              <div class="min-w-0">
                <dt class="t-micro text-muted">Evidence</dt>
                <dd class="t-label" :class="evidence ? 'text-success' : 'text-muted'">
                  {{ evidence ? `${evidence} of 2 added` : 'None yet' }}
                </dd>
              </div>
            </dl>
            <p class="mt-4 flex flex-wrap items-center justify-between gap-2">
              <span
                class="t-micro flex items-center gap-1 border-2 border-line px-3 py-2"
                :class="!form.proofUrl && 'opacity-40'"
                >Proof of work <BaseIcon name="open_in_new" :size="15"
              /></span>
              <BaseChip v-if="certificate" icon="verified_user"
                >Certificate attached ({{ formatBytes(certificate.size) }})</BaseChip
              >
            </p>
          </div>
          <p class="t-micro flex items-center gap-1.5 bg-plinth px-4 py-2 text-plinth-ink">
            <BaseIcon name="account_balance" :size="15" /> LancerSky experience record
          </p>
        </article>
        <div class="card p-4">
          <p class="t-label">Show your work</p>
          <p class="mt-1 text-[13px] text-muted">
            A proof link and a certificate help clients trust an entry.
          </p>
        </div>
      </aside>
    </div>
  </div>
</template>
