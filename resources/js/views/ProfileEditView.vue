<script setup>
// Edit profile. The form starts from the signed-in user's profile row (blank when there is
// none yet) and "Save profile" creates or updates it on the server, photo included. The photo
// is previewed in the browser and uploaded with Save. Section 04 lists the owner's real
// experiences (from the experiences store); the up to 3 ticked ones are saved with the profile
// and shown on Profile, in the order they were ticked.
import {
  CheckboxIndicator,
  CheckboxRoot,
  RadioGroupItem,
  RadioGroupRoot,
} from 'reka-ui'
import { computed, nextTick, onMounted, reactive, ref, watch } from 'vue'
import { useRoute } from 'vue-router'

import PageSkeleton from '@/components/skeletons/PageSkeleton.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseChip from '@/components/ui/BaseChip.vue'
import BaseField from '@/components/ui/BaseField.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import EmptyState from '@/components/ui/EmptyState.vue'
import FileDrop from '@/components/ui/FileDrop.vue'
import PageStrip from '@/components/ui/PageStrip.vue'
import SectionHead from '@/components/ui/SectionHead.vue'
import TagInput from '@/components/ui/TagInput.vue'
import { useFirstLoad } from '@/composables/useFirstLoad'
import { useGoBack } from '@/composables/useGoBack'
import { useToast } from '@/composables/useToast'
import { AVAILABILITY, CITIES, LIMITS } from '@/data/constants'
import { errorText } from '@/stores/auth'
import { useExperiencesStore } from '@/stores/experiences'
import { useProfileStore } from '@/stores/profile'
import { IMAGE_TYPES, imageToDataUrl } from '@/utils/files'
import { organisation, period, typeLabel } from '@/utils/experience'
import { initials } from '@/utils/format'
import { profileCompleteness } from '@/utils/profile'

const route = useRoute()
const toast = useToast()
const store = useProfileStore()
const experienceStore = useExperiencesStore()

// What an empty form holds. Availability starts as "available", as the table's default does.
const BLANK = {
  name: '',
  city: '',
  state: '',
  availability: 'available',
  workType: '',
  portfolio: '',
  bio: '',
  territory: '',
  stack: '',
  billing: '',
  response: '',
  skills: [],
  primarySkills: [],
  photo: '',
  shownExperiences: [],
}
// The ticked experiences come from the experiences store: the ones Profile shows now.
const initial = () =>
  JSON.parse(
    JSON.stringify({
      ...BLANK,
      ...(store.profile ?? {}),
      shownExperiences: experienceStore.shownOnProfile.map((entry) => entry.id),
    }),
  )

// Experiences are created, edited and deleted on the Experience page; here they are only chosen.
const MAX_SHOWN = LIMITS.experiencesOnProfile
const experiences = computed(() => experienceStore.items)

const start = ref(JSON.stringify(initial()))
const form = reactive(initial())
const dirty = computed(() => JSON.stringify(form) !== start.value)
// The photo file picked in this visit (the preview in `form.photo` is only a small copy).
const photoFile = ref(null)
const saving = ref(false)
// What the server refused, by field name, shown under the matching field.
const errors = reactive({})

// True while the form is being refilled from the server, so the skills watcher below does
// not mistake the loaded skills for ones the owner just added.
let refilling = false

async function refill() {
  refilling = true
  Object.assign(form, initial())
  start.value = JSON.stringify(initial())
  photoFile.value = null
  await nextTick()
  refilling = false
}

// The answer from the server replaces the form only while the owner has not edited it.
watch(
  () => [store.profile, experienceStore.items],
  () => {
    if (!dirty.value && !saving.value) refill()
  },
)

const DOT = { success: 'bg-success', accent: 'bg-accent', danger: 'bg-danger' }
const TILES = [
  { icon: 'devices', class: 'bg-primary text-on-primary' },
  { icon: 'database', class: 'bg-accent text-on-accent' },
  { icon: 'troubleshoot', class: 'bg-highest text-ink' },
]

// Primary skills: up to 3 of the added skills, shown below the name on Profile. The first
// three skills the owner adds become primary on their own; after that only the owner changes
// them. A removed skill stops being primary. Kept in the same order as the skills list.
const PRIMARY_MAX = LIMITS.primarySkills
const isPrimary = (skill) => form.primarySkills.includes(skill)
const primaryFull = computed(() => form.primarySkills.length >= PRIMARY_MAX)
const inSkillOrder = (picked) => form.skills.filter((skill) => picked.includes(skill))
function togglePrimary(skill) {
  if (isPrimary(skill)) {
    form.primarySkills = form.primarySkills.filter((value) => value !== skill)
  } else if (!primaryFull.value) {
    form.primarySkills = inSkillOrder([...form.primarySkills, skill])
  }
}
watch(
  () => form.skills,
  (now, before) => {
    if (refilling) return
    const picked = form.primarySkills.filter((skill) => now.includes(skill))
    if (now.length <= PRIMARY_MAX) {
      for (const skill of now.filter((value) => !before.includes(value))) {
        if (picked.length < PRIMARY_MAX) picked.push(skill)
      }
    }
    const next = now.filter((skill) => picked.includes(skill))
    if (next.join('\n') !== form.primarySkills.join('\n')) form.primarySkills = next
  },
)

const isShown = (id) => form.shownExperiences.includes(id)
const limitReached = computed(() => form.shownExperiences.length >= MAX_SHOWN)
function toggleExperience(id, checked) {
  if (!checked) form.shownExperiences = form.shownExperiences.filter((value) => value !== id)
  else if (!limitReached.value && !isShown(id)) form.shownExperiences = [...form.shownExperiences, id]
}

// A picked photo is previewed here and uploaded when the owner presses Save.
async function setPhoto(file) {
  try {
    form.photo = await imageToDataUrl(file, 512, 512)
    photoFile.value = file
  } catch {
    toast.error('That image could not be read')
  }
}
function removePhoto() {
  form.photo = ''
  photoFile.value = null
}

// Cancel and Save go back to the page the owner came from (Profile when this page was opened
// directly), which reopens at the place it was left.
const { goBack: leave } = useGoBack({ to: { name: 'profile' }, label: 'Profile' })

async function save() {
  if (saving.value) return
  saving.value = true
  for (const key of Object.keys(errors)) delete errors[key]
  const hadPhoto = JSON.parse(start.value).photo !== ''
  const result = await store.save(form, {
    photoFile: photoFile.value,
    removePhoto: hadPhoto && !form.photo,
  })
  saving.value = false
  if (result.ok) {
    await experienceStore.load() // Profile reads the new places from here
    toast.success('Profile saved')
    leave()
    return
  }
  Object.assign(errors, result.fieldErrors)
  toast.error(errorText(result.error))
}

onMounted(() => {
  store.load()
  experienceStore.load()
})

// The whole page is a skeleton until the profile has loaded the first time. A link to #photo
// scrolls to the photo once the form is on the page.
const loading = useFirstLoad(
  () => store.status,
  () => store.profile !== null,
)
watch(
  loading,
  async (isLoading) => {
    if (isLoading) return
    await nextTick()
    if (route.hash === '#photo') document.getElementById('photo')?.scrollIntoView()
  },
  { immediate: true },
)
</script>

<template>
  <PageSkeleton v-if="loading" label="Loading your profile…" strip body="form" />
  <form v-else class="flex flex-col" novalidate @submit.prevent="save">
    <div class="shell flex flex-col gap-6 py-6">
      <PageStrip>
        <span class="size-2.5 bg-accent" aria-hidden="true" /><span>Profile register // DNH</span
        ><span>Operator: {{ store.profile?.name || '-' }}</span>
        <template #end
          ><span :class="dirty ? 'text-accent-ink' : 'text-success'">{{
            dirty ? 'Draft pending' : 'Up to date'
          }}</span></template
        >
      </PageStrip>

      <header class="flex flex-wrap items-end justify-between gap-4 border-b-2 border-line pb-5">
        <div>
          <h1 class="t-h1">Edit profile</h1>
          <p class="text-muted">Update your freelancer details, skills and location.</p>
        </div>
        <p class="border-2 border-line bg-surface px-4 py-2 text-center">
          <span class="t-micro block text-muted">Profile completeness</span>
          <span class="t-h2 text-success">{{ profileCompleteness(form) }}%</span>
        </p>
      </header>

      <div class="flex min-w-0 flex-col gap-6">
        <section class="card" aria-label="Identity and photo">
          <SectionHead index="01" title="Identity, location & photo" />
          <div class="grid lg:grid-cols-[18rem_minmax(0,1fr)]">
            <!-- The photo: previewed here, uploaded when Save profile is pressed. -->
            <div
              id="photo"
              class="flex flex-col gap-4 border-line p-5 max-lg:border-b-2 lg:border-r-2"
            >
              <h3 class="t-label flex items-center gap-2">
                <BaseIcon name="account_box" class="text-link" /> Profile photo
              </h3>
              <div class="mx-auto size-36 border-2 border-line shadow-card">
                <img
                  v-if="form.photo"
                  :src="form.photo"
                  alt="Your profile photo"
                  class="size-full object-cover"
                />
                <div
                  v-else
                  class="flex size-full items-center justify-center bg-plinth font-display text-4xl font-bold text-plinth-ink"
                >
                  {{ initials(form.name) }}
                </div>
              </div>
              <FileDrop
                :label="form.photo ? 'Replace photo' : 'Upload photo'"
                hint="JPG or PNG, up to 2 MB"
                :types="IMAGE_TYPES"
                @select="setPhoto"
              />
              <p v-if="errors.photo" class="t-micro text-danger" role="alert">
                {{ errors.photo }}
              </p>
              <BaseButton v-if="form.photo" variant="ghost" icon="delete" @click="removePhoto"
                >Remove photo</BaseButton
              >
              <p class="flex gap-2 border-2 border-line bg-raised p-3 text-[13px] text-muted">
                <BaseIcon name="lock" :size="16" /> Saved when you press Save profile.
              </p>
            </div>

            <div class="grid content-start gap-4 p-5 sm:grid-cols-2">
              <BaseField
                v-model="form.name"
                class="sm:col-span-2"
                label="Full name"
                icon="badge"
                maxlength="60"
                autocomplete="name"
                :error="errors.name"
                required
              />
              <BaseField
                v-model="form.city"
                label="Town"
                as="select"
                :options="CITIES"
                :error="errors.city"
                required
              />
              <BaseField
                v-model="form.state"
                label="State / territory"
                :error="errors.state"
                maxlength="60"
                required
              />
              <fieldset class="sm:col-span-2">
                <legend class="t-label mb-2">Availability</legend>
                <p v-if="errors.availability" class="t-micro mb-2 text-danger" role="alert">
                  {{ errors.availability }}
                </p>
                <RadioGroupRoot
                  v-model="form.availability"
                  class="grid gap-3 md:grid-cols-3"
                  aria-label="Availability"
                >
                  <RadioGroupItem
                    v-for="option in AVAILABILITY"
                    :key="option.id"
                    :value="option.id"
                    class="flex cursor-pointer flex-col gap-1 border-2 border-line bg-well p-3 text-left data-[state=checked]:border-accent data-[state=checked]:bg-raised data-[state=checked]:shadow-hard"
                  >
                    <span class="flex items-center justify-between">
                      <span
                        class="flex size-[18px] items-center justify-center border-2 border-line"
                        ><span v-if="form.availability === option.id" class="size-2 bg-primary"
                      /></span>
                      <span class="size-2.5" :class="DOT[option.tone]" aria-hidden="true" />
                    </span>
                    <span class="t-label">{{ option.label }}</span>
                    <span class="text-[13px] text-muted">{{ option.note }}</span>
                  </RadioGroupItem>
                </RadioGroupRoot>
              </fieldset>
              <BaseField
                v-model="form.portfolio"
                class="sm:col-span-2"
                label="Portfolio link"
                type="url"
                icon="link"
                required
                :error="errors.portfolio"
                hint="Your portfolio, GitHub profile or credentials page."
              />
              <BaseField
                v-model="form.workType"
                class="sm:col-span-2"
                label="Work type"
                maxlength="40"
                placeholder="Project & contract"
                :error="errors.workType"
              />
            </div>
          </div>
        </section>

        <section class="card" aria-label="Bio">
          <SectionHead index="02" title="Bio" />
          <div class="flex flex-col gap-4 p-5">
            <BaseField
              v-model="form.bio"
              label="Bio"
              as="textarea"
              rows="5"
              counter
              :maxlength="LIMITS.bio"
              :error="errors.bio"
              hint="Plain text only."
            />
            <div class="grid gap-4 sm:grid-cols-2">
              <BaseField
                v-model="form.territory"
                label="Territory focus"
                maxlength="40"
                :error="errors.territory"
              />
              <BaseField
                v-model="form.stack"
                label="Primary stack"
                maxlength="40"
                :error="errors.stack"
              />
              <BaseField
                v-model="form.billing"
                label="Billing"
                maxlength="40"
                :error="errors.billing"
              />
              <BaseField
                v-model="form.response"
                label="Response time"
                maxlength="40"
                :error="errors.response"
              />
            </div>
          </div>
        </section>

        <section class="card" aria-label="Skills">
          <SectionHead index="03" title="Skills"
            ><span class="t-micro text-link"
              >{{ form.skills.length }} / {{ LIMITS.skillsMax }} added</span
            ></SectionHead
          >
          <div class="flex flex-col gap-5 p-5">
            <TagInput
              v-model="form.skills"
              label="Your skills (1 to 15)"
              noun="skills"
              :max="LIMITS.skillsMax"
              placeholder="e.g. Tailwind CSS, GST invoicing"
              :error="errors.skills"
            />
            <!-- Primary skills: up to 3 of the skills above, shown below the name on Profile. -->
            <div class="flex flex-col gap-2 border-t-2 border-line pt-5">
              <div class="flex items-end justify-between gap-3">
                <h3 class="t-label flex items-center gap-2">
                  <BaseIcon name="star" class="text-accent-ink" /> Primary skills
                </h3>
                <span class="t-micro text-subtle"
                  >{{ form.primarySkills.length }} / {{ PRIMARY_MAX }} primary</span
                >
              </div>
              <p class="text-[13px] text-muted">
                Select up to {{ PRIMARY_MAX }} Primary skills to show on your Profile.
              </p>
              <ul v-if="form.skills.length" class="flex flex-wrap gap-2">
                <li v-for="skill in form.skills" :key="skill">
                  <button
                    type="button"
                    class="t-micro flex items-center gap-1.5 border-2 px-2.5 py-1.5"
                    :class="[
                      isPrimary(skill)
                        ? 'border-accent bg-raised shadow-hard'
                        : 'border-line bg-well',
                      !isPrimary(skill) && primaryFull
                        ? 'cursor-not-allowed opacity-55'
                        : 'cursor-pointer',
                    ]"
                    :aria-pressed="isPrimary(skill)"
                    :disabled="!isPrimary(skill) && primaryFull"
                    @click="togglePrimary(skill)"
                  >
                    <BaseIcon
                      name="star"
                      :size="16"
                      :class="isPrimary(skill) ? 'text-accent-ink' : 'text-subtle'"
                    />
                    {{ skill }}
                  </button>
                </li>
              </ul>
              <p v-else class="text-[13px] text-subtle">
                Add skills above, then choose which ones are primary.
              </p>
              <p v-if="errors.primarySkills" class="t-micro text-danger" role="alert">
                {{ errors.primarySkills }}
              </p>
            </div>
          </div>
        </section>

        <section class="card" aria-label="Experience shown on Profile">
          <SectionHead
            index="04"
            title="Experience on Profile"
            subtitle="Choose up to 3 experiences to show on your Profile. Create, edit and delete them on the Experience page."
            ><span class="t-micro text-link"
              >{{ form.shownExperiences.length }} / {{ MAX_SHOWN }} selected</span
            ></SectionHead
          >
          <div class="flex flex-col gap-3 p-5">
            <ul v-if="experiences.length" class="flex flex-col gap-3">
              <li v-for="(item, index) in experiences" :key="item.id">
                <label
                  class="flex items-start gap-3 border-2 border-line bg-well p-3"
                  :class="[
                    isShown(item.id) && 'border-accent bg-raised shadow-hard',
                    !isShown(item.id) && limitReached
                      ? 'cursor-not-allowed opacity-55'
                      : 'cursor-pointer',
                  ]"
                >
                  <CheckboxRoot
                    :model-value="isShown(item.id)"
                    :disabled="!isShown(item.id) && limitReached"
                    :aria-label="`Show ${item.title} on Profile`"
                    class="mt-3 flex size-[18px] shrink-0 items-center justify-center border-2 border-line bg-well data-[state=checked]:bg-primary data-[state=checked]:text-on-primary"
                    @update:model-value="toggleExperience(item.id, $event)"
                  >
                    <CheckboxIndicator class="flex"
                      ><BaseIcon name="check" :size="16"
                    /></CheckboxIndicator>
                  </CheckboxRoot>
                  <span
                    class="flex size-10 shrink-0 items-center justify-center border-2 border-line"
                    :class="TILES[index % TILES.length].class"
                    ><BaseIcon :name="TILES[index % TILES.length].icon" :size="20"
                  /></span>
                  <span class="min-w-0 flex-1">
                    <span class="flex flex-wrap items-center gap-2">
                      <span class="t-label normal-case">{{ item.title }}</span>
                      <BaseChip tone="primary">{{ typeLabel(item) }}</BaseChip>
                    </span>
                    <span class="t-micro block text-muted">{{ [organisation(item), period(item)].filter(Boolean).join(' · ') }}</span>
                    <span class="mt-1 line-clamp-1 block text-[13px] text-muted">{{
                      item.description
                    }}</span>
                  </span>
                </label>
              </li>
            </ul>
            <p
              v-else-if="experienceStore.status !== 'ready' && experienceStore.status !== 'error'"
              class="t-label text-muted"
              role="status"
            >
              Loading your experiences…
            </p>
            <EmptyState
              v-else-if="experienceStore.status === 'error'"
              icon="cloud_off"
              title="Your experiences could not be loaded"
              message="Check your connection and try again."
            >
              <BaseButton variant="primary" @click="experienceStore.load()">Try again</BaseButton>
            </EmptyState>
            <EmptyState
              v-else
              icon="folder_off"
              title="No experiences yet"
              message="Create your experiences on the Experience page first, then choose which ones to show."
            >
              <BaseButton variant="primary" :to="{ name: 'experience' }">Open Experience</BaseButton>
            </EmptyState>
            <p v-if="limitReached" class="t-micro text-muted" role="status">
              You can show up to {{ MAX_SHOWN }}. Untick one to choose another.
            </p>
            <BaseButton
              v-if="experiences.length"
              class="self-start"
              icon="history_edu"
              size="sm"
              :to="{ name: 'experience' }"
              >Manage experiences</BaseButton
            >
          </div>
        </section>
      </div>
    </div>

    <div class="sticky bottom-0 z-20 border-t-2 border-line bg-surface">
      <div class="shell flex flex-wrap items-center justify-between gap-3 py-2">
        <p v-if="dirty" class="t-label flex items-center gap-2" role="status">
          <span class="size-3 bg-accent" aria-hidden="true" />
          Unsaved changes
        </p>
        <span v-else aria-hidden="true" />
        <div class="flex gap-3">
          <BaseButton size="sm" @click="leave">Cancel</BaseButton>
          <BaseButton type="submit" variant="primary" size="sm" icon="save" :loading="saving"
            >Save profile</BaseButton
          >
        </div>
      </div>
    </div>
  </form>
</template>
