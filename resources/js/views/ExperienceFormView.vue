<script setup>
// Add an experience (/experience/new) and edit one (a fixed sample address for now, see the
// router). The type selector switches between forms; Job, Internship and Projects are built,
// Freelance is not. Typed values are kept when switching. Frontend only: "Save experience" and
// "Delete entry" do nothing, and nothing is validated or stored, because there is no experiences
// table or API yet. Edit mode starts from the sample entry named by `id`, which is a Job.
import { computed, reactive, ref, watch } from 'vue'
import { RouterLink } from 'vue-router'

import InternshipFields from '@/components/experience/InternshipFields.vue'
import { newBuiltProject, newWorkItem } from '@/components/experience/internshipForm'
import JobFields from '@/components/experience/JobFields.vue'
import ProjectFields from '@/components/experience/ProjectFields.vue'
import { newFeature } from '@/components/experience/projectsForm'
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
const MODES = ['On-site', 'Remote', 'Hybrid']
const PROJECT_STATUSES = ['In progress', 'Live / Shipped', 'Archived']

// What differs between the forms that are built. A type missing here has no form yet.
const FORMS = {
  job: {
    intro: 'Record a job: your responsibilities, results and career milestones.',
    basics: 'The main facts: your post, the company and when you worked there.',
    titleLabel: 'Job title / post',
    titlePlaceholder: 'e.g. Frontend Developer',
    companyPlaceholder: 'e.g. Silvassa Textiles Ltd',
    linkLabel: 'Company link (URL)',
    linkPlaceholder: 'https://example.in',
    aboutNumber: '06',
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
    aboutNumber: '05',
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
    aboutNumber: '06',
    aboutNote: 'Optional. Why you started it and what comes next.',
    aboutPlaceholder: 'Write about why you started this build and what comes next...',
  },
}

const type = ref('job')
const current = computed(() => FORMS[type.value])
const typeLabel = computed(() => TYPES.find((option) => option.value === type.value).label)

const profileStore = useProfileStore()
const author = computed(() => profileStore.profile?.name || '-')

const number = computed(() => pad2(sampleExperiences.findIndex((e) => e.id === props.id) + 1))

/** The form's starting values: the entry being edited, or blank when adding. */
function initial() {
  const source = sampleExperiences.find((e) => e.id === props.id)
  return {
    // Shared by the types.
    title: source?.title ?? '',
    company: source?.org ?? '',
    link: '',
    start: '',
    end: '',
    present: false,
    location: source?.location ?? '',
    about: source?.description ?? '',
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
watch(
  () => props.id,
  () => {
    type.value = 'job'
    revert()
  },
)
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
          <span>{{ id ? 'Edit mode' : 'Add mode' }} · {{ typeLabel }}</span>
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
              {{ current?.intro ?? 'This type of experience cannot be recorded yet.' }}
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
            :disabled="Boolean(id)"
            block
          />
          <p v-if="id" class="t-micro flex items-center gap-1.5 text-muted">
            <BaseIcon name="lock" :size="14" /> Type cannot be changed after saving
          </p>
        </div>

        <section v-if="!current" class="card p-5">
          <h2 class="t-h2">{{ typeLabel }} form not built yet</h2>
          <p class="text-sm text-muted">
            Choose Job, Internship or Projects. What you typed there is still kept.
          </p>
        </section>

        <template v-else>
          <section class="card">
            <SectionHead index="01" title="Basics" :subtitle="current.basics">
              <span class="t-micro text-muted">* Required fields</span>
            </SectionHead>
            <div class="grid gap-5 p-5 md:grid-cols-2">
              <BaseField
                v-model="form.title"
                :label="current.titleLabel"
                required
                :maxlength="LIMITS.experienceTitle"
                :placeholder="current.titlePlaceholder"
              />
              <BaseField
                v-if="type !== 'projects'"
                v-model="form.company"
                label="Company"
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
              <template v-else>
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
            </div>
          </section>

          <JobFields v-if="type === 'job'" :form="form.job" />
          <InternshipFields v-else-if="type === 'internship'" :form="form.internship" />
          <ProjectFields v-else :form="form.projects" />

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
                :maxlength="JOB_LIMITS.about"
                :placeholder="current.aboutPlaceholder"
              />
            </div>
          </section>
        </template>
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
          <BaseButton variant="primary" size="sm" icon="save" :disabled="!current"
            >Save experience</BaseButton
          >
        </div>
      </div>
    </div>
  </form>
</template>
