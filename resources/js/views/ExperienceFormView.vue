<script setup>
// Add an experience (/experience/new) and edit one (/experience/<name>/edit). The type selector
// switches between the four forms, and Freelance has a second selector for its three layouts.
// Typed values are kept when switching. Edit mode starts filled from the sample entry and locks
// both selectors. "Save experience" checks the required fields; nothing is stored, and "Delete
// entry" does nothing, because there is no experiences table or API yet.
import { computed, nextTick, reactive, ref, watch } from 'vue'
import { RouterLink } from 'vue-router'

import FreelanceFields from '@/components/experience/FreelanceFields.vue'
import {
  FREELANCE_LIMITS,
  newClientProject,
  newDeliverable,
  newGallerySlot,
  newMetric,
  newSeoDeliverable,
} from '@/components/experience/freelanceForm'
import InternshipFields from '@/components/experience/InternshipFields.vue'
import { newBuiltProject, newWorkItem } from '@/components/experience/internshipForm'
import JobFields from '@/components/experience/JobFields.vue'
import ProjectFields from '@/components/experience/ProjectFields.vue'
import { newFeature } from '@/components/experience/projectsForm'
import {
  newAchievement,
  newMilestone,
  newResponsibility,
} from '@/components/experience/jobForm'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseChip from '@/components/ui/BaseChip.vue'
import BaseField from '@/components/ui/BaseField.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import PageStrip from '@/components/ui/PageStrip.vue'
import SectionHead from '@/components/ui/SectionHead.vue'
import SegmentedControl from '@/components/ui/SegmentedControl.vue'
import { LIMITS } from '@/data/constants'
import {
  EMPLOYMENT_TYPES,
  FREELANCE_SERVICES,
  KINDS,
  MODES,
  PROJECT_STATUSES,
  TYPES,
} from '@/data/experienceOptions'
import { experienceSamples } from '@/data/experienceSamples'
import { useProfileStore } from '@/stores/profile'
import { validateExperience } from '@/utils/experienceValidation'
import { pad2, plural } from '@/utils/format'

const props = defineProps({ slug: { type: String, default: '' } })

// What differs between the three Freelance layouts above their cards.
const FREELANCE_KINDS = {
  logo: {
    intro: 'Record logo, thumbnail or video work: the brief, deliverables and a work gallery.',
    titlePlaceholder: 'e.g. Brand Identity and Thumbnail Design',
    companyPlaceholder: 'e.g. Naroli Artisans Guild',
    services: FREELANCE_SERVICES.logo,
  },
  website: {
    intro: 'Record a client website: screenshot, build stack, performance figures and deliverables.',
    titlePlaceholder: 'e.g. Frontend and Website Building',
    companyPlaceholder: 'e.g. Daman Coastal Resorts',
    services: FREELANCE_SERVICES.website,
  },
  seo: {
    intro: 'Record SEO work and small client projects: result figures, firms and deliverables.',
    titlePlaceholder: 'e.g. Local SEO and Small Client Projects',
    companyPlaceholder: 'e.g. Vapi Industrial Suppliers',
    services: FREELANCE_SERVICES.seo,
  },
}

// What differs between the four forms.
const FORMS = {
  job: {
    intro: 'Record a job: your responsibilities, results and career milestones.',
    basics: 'The main facts: your post, the company and when you worked there.',
    titleLabel: 'Job title / post',
    titlePlaceholder: 'e.g. Frontend Developer',
    companyPlaceholder: 'e.g. Silvassa Textiles Ltd',
    linkLabel: 'Company link (URL)',
    linkPlaceholder: 'https://example.in',
    aboutNumber: '07',
    aboutNote: 'Optional. Tell the story of this job in your own words.',
    aboutPlaceholder:
      'Write a few paragraphs about the work environment, constraints and what you carried forward...',
  },
  internship: {
    intro: 'Record an internship: what you worked on, your certificate and what you built.',
    basics: 'The main facts: your role, the company and when you interned there.',
    titleLabel: 'Post / intern role',
    titlePlaceholder: 'e.g. UI/UX Design Intern',
    companyPlaceholder: 'e.g. DNH Commerce Hub',
    linkLabel: 'Company link (URL)',
    linkPlaceholder: 'https://example.in',
    aboutNumber: '06',
    aboutNote: 'Optional. What you learned, in your own words.',
    aboutPlaceholder: 'Reflect on what you learned from the team and the work...',
  },
  projects: {
    intro: 'Record a personal project: the problem, the tech stack and its key features.',
    basics: 'The main facts: what the project is called and when you worked on it.',
    titleLabel: 'Project title',
    titlePlaceholder: 'e.g. Local Business Directory Engine',
    linkLabel: 'Repository / link (URL)',
    linkPlaceholder: 'https://github.com/you/project',
    aboutNumber: '07',
    aboutNote: 'Optional. Why you started it and what comes next.',
    aboutPlaceholder: 'Write about why you started this build and what comes next...',
  },
  freelance: {
    basics: 'The main facts: the project, the client and when you did the work.',
    titleLabel: 'Project title',
    linkLabel: 'Client link (URL)',
    linkPlaceholder: 'https://example.in',
    aboutNumber: '08',
    aboutNote: 'Optional. The story behind this work, in your own words.',
    aboutPlaceholder: 'Add context on your choices, constraints and the handover...',
  },
}

// The entry being edited; none when adding.
const source = computed(() => experienceSamples.find((entry) => entry.slug === props.slug))

const type = ref(source.value?.type ?? 'job')
const kind = ref(source.value?.kind ?? 'logo')
const current = computed(() =>
  type.value === 'freelance'
    ? { ...FORMS.freelance, ...FREELANCE_KINDS[kind.value] }
    : FORMS[type.value],
)
const typeLabel = computed(() => {
  const label = TYPES.find((option) => option.value === type.value).label
  if (type.value !== 'freelance') return label
  return `${label} (${KINDS.find((option) => option.value === kind.value).label})`
})

const profileStore = useProfileStore()
const author = computed(() => profileStore.profile?.name || '-')

const number = computed(() => pad2(experienceSamples.indexOf(source.value) + 1))

/** An empty form. */
function blank() {
  return {
    // Shared by the types.
    title: '',
    company: '',
    link: '',
    start: '',
    end: '',
    location: '',
    description: '',
    about: '',
    job: {
      speciality: '',
      employmentType: EMPLOYMENT_TYPES[0],
      responsibilities: [newResponsibility()],
      focus: '',
      skills: [],
      achievements: [newAchievement()],
      milestones: [newMilestone()],
    },
    internship: {
      mode: MODES[0],
      department: '',
      work: [newWorkItem()],
      certificate: null,
      projects: [newBuiltProject()],
    },
    projects: {
      subtitle: '',
      status: PROJECT_STATUSES[0],
      team: '',
      platform: '',
      version: '',
      problem: '',
      screenshot: null,
      frontend: [],
      backend: [],
      database: [],
      features: [newFeature()],
    },
    // One object for the three layouts, so the shared cards carry over between them.
    freelance: {
      // One per layout, because each has its own list of services.
      serviceType: Object.fromEntries(
        KINDS.map(({ value }) => [value, FREELANCE_KINDS[value].services[0]]),
      ),
      revisions: '',
      brief: '',
      deliverables: [newDeliverable()],
      outcome: '',
      gallery: Array.from({ length: FREELANCE_LIMITS.gallery }, newGallerySlot),
      services: [],
      screenshot: null,
      liveUrl: '',
      stack: [],
      websiteMetrics: [newMetric()],
      seoMetrics: [newMetric()],
      clients: [newClientProject()],
      seoDeliverables: [newSeoDeliverable()],
      seoTags: [],
    },
  }
}

/**
 * The form's starting values: blank when adding. When editing, a copy of the entry laid over the
 * blank form, so typing never changes the sample and the fields it leaves out stay usable.
 */
function initial() {
  const form = blank()
  if (!source.value) return form
  for (const [key, value] of Object.entries(structuredClone(source.value))) {
    if (!(key in form)) continue
    form[key] = typeof value === 'object' ? { ...form[key], ...value } : value
  }
  const defaults = blank().freelance.serviceType
  form.freelance.serviceType = { ...defaults, ...form.freelance.serviceType }
  return form
}
const form = reactive(initial())

// A project still in progress has no end date. (With the backend the server will fill it in
// when a project becomes Live / Shipped; until then it is typed.)
const endBlocked = computed(
  () => type.value === 'projects' && form.projects.status === 'In progress',
)
// The date is shared by the types, so a blocked field only shows empty: a date typed for a job
// is not lost by looking at the Projects form.
const endDate = computed({
  get: () => (endBlocked.value ? '' : form.end),
  set: (value) => (form.end = value),
})
const endHint = computed(() => {
  if (endBlocked.value) return 'Available when Status is Live / Shipped or Archived.'
  if (type.value !== 'projects') return 'Leave empty if still ongoing.'
  return form.projects.status === 'Archived'
    ? 'The date you stopped working on it.'
    : 'The date it went live.'
})

// The form as it was last loaded, to tell whether anything has been typed since. Row ids are
// left out because new ones are handed out every time.
const snapshot = () => JSON.stringify(form, (key, value) => (key === 'id' ? undefined : value))
const loaded = ref(snapshot())
const dirty = computed(() => snapshot() !== loaded.value)

// Messages appear only after Save is pressed, then follow what is typed.
const attempted = ref(false)
const errors = computed(() =>
  attempted.value ? validateExperience(form, type.value, kind.value) : {},
)
const problems = computed(() => Object.keys(errors.value).length)
watch([type, kind], () => (attempted.value = false))

const formElement = ref(null)

/** Checks the form and shows the first thing missing. Saving itself needs the backend. */
async function save() {
  attempted.value = true
  await nextTick()
  const first = formElement.value.querySelector('[aria-invalid="true"], [data-invalid]')
  first?.focus({ preventScroll: true })
  first?.scrollIntoView({ block: 'center' })
}

function revert() {
  attempted.value = false
  Object.assign(form, initial())
  loaded.value = snapshot()
}

// Vue reuses this component when moving between editing and adding.
watch(
  () => props.slug,
  () => {
    type.value = source.value?.type ?? 'job'
    kind.value = source.value?.kind ?? 'logo'
    revert()
  },
)
</script>

<template>
  <form ref="formElement" novalidate @submit.prevent>
    <div class="shell flex flex-col gap-6 py-6">
      <PageStrip>
        <RouterLink :to="{ name: 'experience' }" class="flex items-center gap-1 py-1 hover:text-link"
          ><BaseIcon name="arrow_back" :size="15" /> Experience</RouterLink
        >
        <span aria-hidden="true">/</span
        ><span class="text-success">{{ slug ? 'Editing entry' : 'New entry' }}</span>
        <template #end>
          <span>{{ slug ? 'Edit mode' : 'Add mode' }} · {{ typeLabel }}</span>
          <template v-if="slug">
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
              {{ slug ? `Edit experience #${number}` : 'Add experience' }}
            </h1>
            <p class="text-sm text-muted">
              {{ current.intro }}
            </p>
          </div>
          <p class="border-l-2 border-line pl-4 text-right">
            <span class="t-micro block text-muted">Recorded by</span>
            <span class="t-micro text-accent-ink">{{ author }}</span>
          </p>
        </div>

        <div class="flex flex-col gap-2">
          <SegmentedControl
            v-model="type"
            label="Experience type"
            :options="TYPES"
            :disabled="Boolean(slug)"
            block
          />
          <SegmentedControl
            v-if="type === 'freelance'"
            v-model="kind"
            label="Freelance work"
            :options="KINDS"
            :disabled="Boolean(slug)"
            block
          />
          <p v-if="slug" class="t-micro flex items-center gap-1.5 text-muted">
            <BaseIcon name="lock" :size="14" /> Type cannot be changed after saving
          </p>
        </div>

        <section class="card">
          <SectionHead index="01" title="Basics" :subtitle="current.basics">
            <span class="t-micro text-muted">* Required fields</span>
          </SectionHead>
          <div class="grid gap-5 p-5 md:grid-cols-2">
            <BaseField
              v-model="form.title"
              :error="errors.title"
              :label="current.titleLabel"
              required
              :maxlength="LIMITS.experienceTitle"
              :placeholder="current.titlePlaceholder"
            />
            <BaseField
              v-if="type !== 'projects'"
              v-model="form.company"
              :error="errors.company"
              :label="type === 'freelance' ? 'Client' : 'Company'"
              icon="corporate_fare"
              maxlength="80"
              required
              :placeholder="current.companyPlaceholder"
            />
            <BaseField
              v-else
              v-model="form.projects.subtitle"
              label="Subtitle"
              maxlength="80"
              placeholder="e.g. Personal open-source build"
            />
            <BaseField
              v-if="type === 'job'"
              v-model="form.job.speciality"
              label="Speciality"
              maxlength="60"
              placeholder="e.g. Vue.js &amp; Billing Systems"
            />
            <BaseField
              v-if="type === 'freelance'"
              v-model="form.freelance.serviceType[kind]"
              label="Service type"
              as="select"
              :options="current.services"
            />
            <BaseField
              v-model="form.link"
              :label="current.linkLabel"
              type="url"
              icon="link"
              :placeholder="current.linkPlaceholder"
            />
            <BaseField
              v-if="type !== 'job'"
              v-model="form.location"
              label="Location"
              maxlength="40"
              placeholder="e.g. Vapi"
            />
            <BaseField
              v-model="form.start"
              label="Start date"
              type="date"
              required
              :error="errors.start"
            />
            <BaseField
              v-model="endDate"
              label="End date"
              type="date"
              :min="form.start || undefined"
              :disabled="endBlocked"
              :class="endBlocked && 'opacity-55'"
              :hint="endHint"
            />
            <template v-if="type === 'job'">
              <BaseField
                v-model="form.location"
                label="Location"
                maxlength="40"
                placeholder="e.g. Silvassa"
              />
              <BaseField
                v-model="form.job.employmentType"
                label="Employment type"
                as="select"
                :options="EMPLOYMENT_TYPES"
              />
            </template>
            <template v-else-if="type === 'internship'">
              <BaseField v-model="form.internship.mode" label="Mode" as="select" :options="MODES" />
              <BaseField
                v-model="form.internship.department"
                label="Department / team"
                maxlength="60"
                placeholder="e.g. Design team"
              />
            </template>
            <template v-else-if="type === 'projects'">
              <BaseField
                v-model="form.projects.status"
                label="Status"
                as="select"
                :options="PROJECT_STATUSES"
              />
              <BaseField
                v-model="form.projects.team"
                label="Team"
                maxlength="40"
                placeholder="e.g. Solo"
              />
              <BaseField
                v-model="form.projects.platform"
                label="Platform"
                maxlength="40"
                placeholder="e.g. Web"
              />
              <BaseField
                v-model="form.projects.version"
                label="Version"
                maxlength="20"
                placeholder="e.g. v0.4"
              />
            </template>
            <template v-else>
              <BaseField
                v-model="form.freelance.revisions"
                label="Revision rounds"
                maxlength="20"
                placeholder="e.g. 2 rounds"
              />
            </template>
          </div>
        </section>

        <section class="card">
          <SectionHead
            index="02"
            title="Description"
            subtitle="Shown on your experience list card."
          >
            <span class="t-micro text-muted">* Required</span>
          </SectionHead>
          <div class="p-5">
            <BaseField
              v-model="form.description"
              :error="errors.description"
              label="Description"
              hide-label
              as="textarea"
              rows="3"
              required
              counter
              :maxlength="LIMITS.experienceSummary"
              placeholder="In one or two sentences, what was this and what did you do?"
            />
          </div>
        </section>

        <JobFields v-if="type === 'job'" :form="form.job" :errors="errors" />
        <InternshipFields
          v-else-if="type === 'internship'"
          :form="form.internship"
          :errors="errors"
        />
        <ProjectFields v-else-if="type === 'projects'" :form="form.projects" :errors="errors" />
        <FreelanceFields v-else :form="form.freelance" :kind="kind" :errors="errors" />

        <section class="card">
          <SectionHead
            :index="current.aboutNumber"
            title="About this experience"
            :subtitle="current.aboutNote"
          />
          <div class="p-5">
            <BaseField
              v-model="form.about"
              label="About this experience"
              hide-label
              as="textarea"
              rows="5"
              counter
              :maxlength="LIMITS.experienceAbout"
              :placeholder="current.aboutPlaceholder"
            />
          </div>
        </section>
      </div>
    </div>

    <div class="sticky bottom-0 z-20 border-t-2 border-line bg-surface">
      <div class="shell flex flex-wrap items-center justify-between gap-3 py-2">
        <!-- Save only checks the form: storing and deleting need the backend. -->
        <div class="flex flex-wrap items-center gap-4">
          <p v-if="dirty" class="t-label flex items-center gap-2" role="status">
            <span class="size-3 bg-accent" aria-hidden="true" />
            Unsaved changes
          </p>
          <p v-if="problems" class="t-label text-danger" role="status">
            {{ plural(problems, 'field needs attention', 'fields need attention') }}
          </p>
          <p v-else-if="attempted" class="t-label text-success" role="status">
            Nothing is missing. Saving comes with the backend.
          </p>
          <button v-if="slug" type="button" class="t-micro py-1 text-danger underline">
            Delete entry
          </button>
        </div>
        <div class="flex flex-wrap gap-3">
          <BaseButton size="sm" :to="{ name: 'experience' }">Cancel</BaseButton>
          <BaseButton variant="primary" size="sm" icon="save" @click="save"
            >Save experience</BaseButton
          >
        </div>
      </div>
    </div>
  </form>
</template>
