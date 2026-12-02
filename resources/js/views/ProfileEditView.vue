<script setup>
// Edit profile. SAMPLE DATA and nothing is saved: the form starts from `sampleProfile` and
// "Save profile" does nothing until the profile backend exists (owner's choice). Typing
// and the photo preview work in the browser only.
import {
  CheckboxIndicator,
  CheckboxRoot,
  RadioGroupItem,
  RadioGroupRoot,
} from 'reka-ui'
import { computed, onMounted, reactive } from 'vue'
import { useRoute } from 'vue-router'

import BaseButton from '@/components/ui/BaseButton.vue'
import BaseChip from '@/components/ui/BaseChip.vue'
import BaseField from '@/components/ui/BaseField.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import EmptyState from '@/components/ui/EmptyState.vue'
import FileDrop from '@/components/ui/FileDrop.vue'
import PageStrip from '@/components/ui/PageStrip.vue'
import SectionHead from '@/components/ui/SectionHead.vue'
import TagInput from '@/components/ui/TagInput.vue'
import { useToast } from '@/composables/useToast'
import { AVAILABILITY, CITIES, LIMITS } from '@/data/constants'
import { sampleExperiences, sampleProfile } from '@/data/sample'
import { IMAGE_TYPES, imageToDataUrl } from '@/utils/files'
import { initials } from '@/utils/format'
import { profileCompleteness } from '@/utils/profile'

const route = useRoute()
const toast = useToast()

const FIELDS = [
  'name',
  'headline',
  'city',
  'state',
  'availability',
  'workType',
  'skills',
  'portfolio',
  'secondaryLink',
  'bio',
  'photo',
  'territory',
  'stack',
  'billing',
  'response',
]
// Experiences are created, edited and deleted on their own page (not built yet). Here the
// owner only picks which ones Profile shows; the choice starts as what Profile shows now.
const MAX_SHOWN = LIMITS.experiencesOnProfile
const experiences = sampleExperiences
const initial = () =>
  JSON.parse(
    JSON.stringify({
      ...Object.fromEntries(FIELDS.map((key) => [key, sampleProfile[key] ?? ''])),
      shownExperiences: experiences.slice(0, MAX_SHOWN).map((item) => item.id),
    }),
  )
const start = JSON.stringify(initial())
const form = reactive(initial())
const dirty = computed(() => JSON.stringify(form) !== start)

const DOT = { success: 'bg-success', accent: 'bg-accent', danger: 'bg-danger' }
const TILES = [
  { icon: 'devices', class: 'bg-primary text-on-primary' },
  { icon: 'database', class: 'bg-accent text-on-accent' },
  { icon: 'troubleshoot', class: 'bg-highest text-ink' },
]

const isShown = (id) => form.shownExperiences.includes(id)
const limitReached = computed(() => form.shownExperiences.length >= MAX_SHOWN)
function toggleExperience(id, checked) {
  if (!checked) form.shownExperiences = form.shownExperiences.filter((value) => value !== id)
  else if (!limitReached.value && !isShown(id)) form.shownExperiences = [...form.shownExperiences, id]
}

// The photo is only a preview in this browser; it is not uploaded or stored.
async function setPhoto(file) {
  try {
    form.photo = await imageToDataUrl(file, 512, 512)
  } catch {
    toast.error('That image could not be read')
  }
}

// Saving is not built yet, so submitting does nothing.
function save() {}

onMounted(() => {
  if (route.hash === '#photo') document.getElementById('photo')?.scrollIntoView()
})
</script>

<template>
  <form class="flex flex-col" novalidate @submit.prevent="save">
    <div class="shell flex flex-col gap-6 py-6">
      <PageStrip>
        <span class="size-2.5 bg-accent" aria-hidden="true" /><span>Profile register // DNH</span
        ><span>Operator: {{ sampleProfile.name }}</span>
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
            <!-- The photo: only a preview in this browser, nothing is uploaded. -->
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
              <BaseButton v-if="form.photo" variant="ghost" icon="delete" @click="form.photo = ''"
                >Remove photo</BaseButton
              >
              <p class="flex gap-2 border-2 border-line bg-raised p-3 text-[13px] text-muted">
                <BaseIcon name="lock" :size="16" /> Photo changes are not saved yet.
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
                required
              />
              <BaseField
                v-model="form.headline"
                class="sm:col-span-2"
                label="Headline"
                maxlength="60"
                placeholder="Web designer and developer"
              />
              <BaseField v-model="form.city" label="Town" as="select" :options="CITIES" required />
              <BaseField
                v-model="form.state"
                label="State / territory"
                maxlength="60"
                required
              />
              <fieldset class="sm:col-span-2">
                <legend class="t-label mb-2">Availability</legend>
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
                v-model="form.workType"
                class="sm:col-span-2"
                label="Work type"
                maxlength="40"
                placeholder="Project & contract"
              />
            </div>
          </div>
        </section>

        <section class="card" aria-label="Skills">
          <SectionHead index="02" title="Skills"
            ><span class="t-micro text-link"
              >{{ form.skills.length }} / {{ LIMITS.skillsMax }} added</span
            ></SectionHead
          >
          <div class="p-5">
            <TagInput
              v-model="form.skills"
              label="Your skills (1 to 15)"
              noun="skills"
              :max="LIMITS.skillsMax"
              placeholder="e.g. Tailwind CSS, GST invoicing"
            />
          </div>
        </section>

        <section class="card" aria-label="Portfolio and bio">
          <SectionHead index="03" title="Portfolio & bio" />
          <div class="flex flex-col gap-4 p-5">
            <BaseField
              v-model="form.portfolio"
              label="Portfolio link"
              type="url"
              icon="link"
              required
              hint="Your portfolio, GitHub profile or credentials page."
            />
            <BaseField
              v-model="form.secondaryLink"
              label="Second link (optional)"
              type="url"
              icon="verified_user"
              placeholder="https://"
            />
            <BaseField
              v-model="form.bio"
              label="Bio"
              as="textarea"
              rows="5"
              counter
              :maxlength="LIMITS.bio"
              hint="Plain text only."
            />
            <div class="grid gap-4 sm:grid-cols-2">
              <BaseField v-model="form.territory" label="Territory focus" maxlength="40" />
              <BaseField v-model="form.stack" label="Primary stack" maxlength="40" />
              <BaseField v-model="form.billing" label="Billing" maxlength="40" />
              <BaseField v-model="form.response" label="Response time" maxlength="40" />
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
                      <BaseChip v-if="item.tag" tone="primary">{{ item.tag }}</BaseChip>
                    </span>
                    <span class="t-micro block text-muted">{{ item.org }} · {{ item.period }}</span>
                    <span class="mt-1 line-clamp-1 block text-[13px] text-muted">{{
                      item.description
                    }}</span>
                  </span>
                </label>
              </li>
            </ul>
            <EmptyState
              v-else
              icon="folder_off"
              title="No experiences yet"
              message="Create your experiences on the Experience page first, then choose which ones to show."
            >
              <BaseButton variant="primary">Open Experience</BaseButton>
            </EmptyState>
            <p v-if="limitReached" class="t-micro text-muted" role="status">
              You can show up to {{ MAX_SHOWN }}. Untick one to choose another.
            </p>
            <!-- The Experience page does not exist yet, so this does nothing. -->
            <BaseButton v-if="experiences.length" class="self-start" icon="history_edu" size="sm"
              >Manage experiences</BaseButton
            >
          </div>
        </section>
      </div>
    </div>

    <div class="sticky bottom-0 z-20 border-t-2 border-line bg-surface">
      <div class="shell flex flex-wrap items-center justify-between gap-3 py-3">
        <p class="t-label flex items-center gap-2" role="status">
          <span class="size-3" :class="dirty ? 'bg-accent' : 'bg-success'" aria-hidden="true" />
          {{ dirty ? 'Unsaved changes' : 'No unsaved changes' }}
        </p>
        <div class="flex gap-3">
          <BaseButton :to="{ name: 'profile' }">Cancel</BaseButton>
          <BaseButton type="submit" variant="primary" size="lg" icon="save"
            >Save profile</BaseButton
          >
        </div>
      </div>
    </div>
  </form>
</template>
