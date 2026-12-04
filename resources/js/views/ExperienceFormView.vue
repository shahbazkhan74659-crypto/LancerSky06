<script setup>
// Add an experience (/experience/new) and edit one (a fixed sample address for now, see the
// router). Only the Job form is built, and the type selector is not wired up yet. Frontend only:
// "Save experience" and "Delete entry" do nothing, and nothing is validated or stored, because
// there is no experiences table or API yet. Edit mode starts from the sample entry named by `id`.
import { computed, reactive, ref, watch } from 'vue'
import { RouterLink } from 'vue-router'

import JobFields from '@/components/experience/JobFields.vue'
import {
  JOB_LIMITS,
  newAchievement,
  newMilestone,
  newResponsibility,
} from '@/components/experience/jobForm'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseCheckbox from '@/components/ui/BaseCheckbox.vue'
import BaseChip from '@/components/ui/BaseChip.vue'
import BaseField from '@/components/ui/BaseField.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import PageStrip from '@/components/ui/PageStrip.vue'
import SectionHead from '@/components/ui/SectionHead.vue'
import SegmentedControl from '@/components/ui/SegmentedControl.vue'
import { LIMITS } from '@/data/constants'
import { sampleExperiences } from '@/data/sample'
import { useProfileStore } from '@/stores/profile'
import { pad2 } from '@/utils/format'

const props = defineProps({ id: { type: String, default: '' } })

const TYPES = [
  { value: 'job', label: 'Job', icon: 'work' },
  { value: 'freelance', label: 'Freelance', icon: 'handshake' },
  { value: 'internship', label: 'Internship', icon: 'school' },
  { value: 'projects', label: 'Projects', icon: 'terminal' },
]
const EMPLOYMENT_TYPES = ['Full-time', 'Part-time', 'Contract']

const profileStore = useProfileStore()
const author = computed(() => profileStore.profile?.name || '-')

const number = computed(() => pad2(sampleExperiences.findIndex((e) => e.id === props.id) + 1))

/** The form's starting values: the entry being edited, or blank when adding. */
function initial() {
  const source = sampleExperiences.find((e) => e.id === props.id)
  return {
    title: source?.title ?? '',
    company: source?.org ?? '',
    speciality: '',
    link: '',
    start: '',
    end: '',
    present: false,
    location: source?.location ?? '',
    employmentType: EMPLOYMENT_TYPES[0],
    responsibilities: [newResponsibility()],
    focus: '',
    skills: [],
    achievements: [newAchievement()],
    milestones: [newMilestone()],
    about: source?.description ?? '',
  }
}
const form = reactive(initial())

// The form as it was last loaded, to tell whether anything has been typed since. Row ids are
// left out because new ones are handed out every time.
const snapshot = () => JSON.stringify(form, (key, value) => (key === 'id' ? undefined : value))
const loaded = ref(snapshot())
const dirty = computed(() => snapshot() !== loaded.value)

function revert() {
  Object.assign(form, initial())
  loaded.value = snapshot()
}

// Vue reuses this component when moving between editing and adding.
watch(() => props.id, revert)
</script>

<template>
  <form novalidate @submit.prevent>
    <div class="shell flex flex-col gap-6 py-6">
      <PageStrip>
        <RouterLink :to="{ name: 'experience' }" class="flex items-center gap-1 py-1 hover:text-link"
          ><BaseIcon name="arrow_back" :size="15" /> Experience</RouterLink
        >
        <span aria-hidden="true">/</span
        ><span class="text-success">{{ id ? 'Editing entry' : 'New entry' }}</span>
        <template #end>
          <span>{{ id ? 'Edit mode' : 'Add mode' }} · Job</span>
          <template v-if="id">
            <BaseChip tone="accent">Sample data</BaseChip>
            <RouterLink :to="{ name: 'experience-new' }" class="t-micro py-1 text-link underline"
              >+ Add blank entry</RouterLink
            >
          </template>
        </template>
      </PageStrip>

      <div class="mx-auto flex w-full max-w-[68.75rem] flex-col gap-6">
        <div class="card flex flex-wrap items-center justify-between gap-x-4 gap-y-2 px-5 py-2.5">
          <div class="min-w-0">
            <h1 class="t-h2">
              {{ id ? `Edit experience #${number}` : 'Add experience' }}
            </h1>
            <p class="text-sm text-muted">
              Record a job: your responsibilities, results and career milestones.
            </p>
          </div>
          <p class="border-l-2 border-line pl-4 text-right">
            <span class="t-micro block text-muted">Recorded by</span>
            <span class="t-micro text-accent-ink">{{ author }}</span>
          </p>
        </div>

        <!-- Not wired up yet: the value is fixed and changes are ignored. -->
        <SegmentedControl
          model-value="job"
          label="Experience type"
          :options="TYPES"
          block
          @update:model-value="() => {}"
        />

        <section class="card">
          <SectionHead index="01" title="Basics" subtitle="The main facts: your post, the company and when you worked there.">
            <span class="t-micro text-muted">* Required fields</span>
          </SectionHead>
          <div class="grid gap-5 p-5 md:grid-cols-2">
            <BaseField
              v-model="form.title"
              label="Job title / post"
              required
              :maxlength="LIMITS.experienceTitle"
              placeholder="e.g. Frontend Developer"
            />
            <BaseField
              v-model="form.company"
              label="Company"
              icon="corporate_fare"
              maxlength="80"
              required
              placeholder="e.g. Silvassa Textiles Ltd"
            />
            <BaseField
              v-model="form.speciality"
              label="Speciality"
              maxlength="60"
              placeholder="e.g. Vue.js &amp; Billing Systems"
            />
            <BaseField
              v-model="form.link"
              label="Company link (URL)"
              type="url"
              icon="link"
              placeholder="https://example.in"
            />
            <BaseField v-model="form.start" label="Start month" type="month" required />
            <div class="flex min-w-0 flex-col gap-1.5">
              <BaseField
                v-model="form.end"
                label="End month"
                type="month"
                :disabled="form.present"
                :class="form.present && 'opacity-55'"
              />
              <BaseCheckbox v-model="form.present" label="Ongoing / Present" />
            </div>
            <BaseField
              v-model="form.location"
              label="Location"
              maxlength="40"
              placeholder="e.g. Silvassa"
            />
            <BaseField
              v-model="form.employmentType"
              label="Employment type"
              as="select"
              :options="EMPLOYMENT_TYPES"
            />
          </div>
        </section>

        <JobFields :form="form" />

        <section class="card">
          <SectionHead index="06" title="About this experience" subtitle="Optional. Tell the story of this job in your own words." />
          <div class="p-5">
            <BaseField
              v-model="form.about"
              label="About this experience"
              hide-label
              as="textarea"
              rows="5"
              counter
              :maxlength="JOB_LIMITS.about"
              placeholder="Write a few paragraphs about the work environment, constraints and what you carried forward..."
            />
          </div>
        </section>
      </div>
    </div>

    <div class="sticky bottom-0 z-20 border-t-2 border-line bg-surface">
      <div class="shell flex flex-wrap items-center justify-between gap-3 py-2">
        <!-- Saving and deleting need the backend; those buttons do nothing until then. -->
        <div class="flex flex-wrap items-center gap-4">
          <p v-if="dirty" class="t-label flex items-center gap-2" role="status">
            <span class="size-3 bg-accent" aria-hidden="true" />
            Unsaved changes
          </p>
          <button v-if="id" type="button" class="t-micro py-1 text-danger underline">
            Delete entry
          </button>
        </div>
        <div class="flex flex-wrap gap-3">
          <BaseButton size="sm" :to="{ name: 'experience' }">Cancel</BaseButton>
          <BaseButton variant="primary" size="sm" icon="save">Save experience</BaseButton>
        </div>
      </div>
    </div>
  </form>
</template>
