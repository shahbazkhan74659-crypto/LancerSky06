<script setup>
// Add a lead (/leads/new) and edit one (/leads/<id>/edit). Errors appear only after Save is
// pressed, then follow what is typed; what the server refuses shows under the matching field.
// Save writes to the server through the leads store.
import { computed, nextTick, reactive, ref, watch } from 'vue'
import { useRouter } from 'vue-router'

import BackLink from '@/components/ui/BackLink.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseCheckbox from '@/components/ui/BaseCheckbox.vue'
import BaseField from '@/components/ui/BaseField.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import PageStrip from '@/components/ui/PageStrip.vue'
import SectionHead from '@/components/ui/SectionHead.vue'
import { useGoBack } from '@/composables/useGoBack'
import { useToast } from '@/composables/useToast'
import { CATEGORIES, CITIES, LEAD_STAGES, LIMITS, NEEDS, TERRITORY } from '@/data/constants'
import { emptyLead, useLeadsStore } from '@/stores/leads'
import { plural } from '@/utils/format'
import * as rules from '@/utils/validators'

const props = defineProps({ id: { type: String, default: '' } })

const store = useLeadsStore()
const router = useRouter()
const { goBack } = useGoBack({ to: { name: 'leads' }, label: 'Clients' })
const toast = useToast()

// The lead being edited; none when adding. The router has checked that the id exists.
const source = computed(() => store.byId(props.id))

/** The form's starting values: blank, or a copy of the lead being edited. */
function initial() {
  const blank = emptyLead()
  const lead = source.value
  const form = Object.fromEntries(
    Object.entries(blank).map(([key, value]) => [key, lead?.[key] ?? value]),
  )
  // Inputs hold text, so "no value", "no score" and "no date" are empty strings.
  return {
    ...form,
    needs: [...form.needs],
    value: form.value || '',
    score: form.score ?? '',
    followUp: form.followUp ?? '',
  }
}
const form = reactive(initial())

// The form as it was loaded or last saved, to tell whether anything has been typed since.
const loaded = ref(JSON.stringify(form))
const dirty = computed(() => JSON.stringify(form) !== loaded.value)

function validate() {
  const score = Number(form.score)
  return rules.collectErrors({
    name: rules.required(form.name, 'Business name'),
    category: rules.required(form.category, 'Industry'),
    city: rules.required(form.city, 'Town'),
    phone: rules.phone(form.phone),
    whatsapp: rules.phone(form.whatsapp),
    email: rules.email(form.email, { optional: true }),
    website: rules.url(form.website),
    value: /^[\d,₹\s]*$/.test(String(form.value)) ? '' : 'Enter a number in rupees.',
    score: form.score === '' || (score >= 0 && score <= 100) ? '' : 'Enter a number from 0 to 100.',
  })
}

const attempted = ref(false)
// What the server refused on the last Save, by field; cleared as soon as the form changes.
const serverErrors = ref({})
const errors = computed(() => ({
  ...(attempted.value ? validate() : {}),
  ...serverErrors.value,
}))
const problems = computed(() => Object.keys(errors.value).length)

function toggleNeed(need) {
  form.needs = form.needs.includes(need)
    ? form.needs.filter((item) => item !== need)
    : [...form.needs, need]
}

const formElement = ref(null)
const assessment = ref(null)

watch(form, () => (serverErrors.value = {}), { deep: true })

async function showFirstProblem() {
  if (errors.value.score) assessment.value.open = true // its field is inside a closed box
  await nextTick()
  const first = formElement.value.querySelector('[aria-invalid="true"]')
  first?.focus({ preventScroll: true })
  first?.scrollIntoView({ block: 'center' })
}

const saving = ref(false)
async function save() {
  if (saving.value) return
  attempted.value = true
  if (problems.value) return showFirstProblem()

  saving.value = true
  const result = await store.save(props.id || null, { ...form })
  saving.value = false
  if (!result.ok) {
    toast.error(result.error)
    serverErrors.value = result.fieldErrors
    return showFirstProblem()
  }
  loaded.value = JSON.stringify(form)
  toast.success(props.id ? 'Lead updated' : 'Lead added to your register')
  // After an edit the register opens with that lead still selected.
  router.replace({ name: 'leads', state: props.id ? { selected: props.id } : {} })
}
</script>

<template>
  <form ref="formElement" novalidate @submit.prevent="save">
    <div class="shell flex flex-col gap-5 py-6">
      <PageStrip>
        <BackLink :fallback="{ to: { name: 'leads' }, label: 'Clients' }" />
        <span aria-hidden="true">/</span>
        <span class="text-success">{{ source ? `Editing ${source.code}` : 'New draft' }}</span>
      </PageStrip>

      <div class="card flex flex-wrap items-center justify-between gap-x-4 gap-y-2 px-5 py-2.5">
        <div class="min-w-0">
          <h1 class="t-h2">{{ source ? `Edit lead: ${source.name}` : 'New lead record' }}</h1>
          <p class="text-sm text-muted">The business, what it needs and how to reach it.</p>
        </div>
        <p class="border-l-2 border-line pl-4 text-right">
          <span class="t-micro block text-muted">Client register</span>
          <span class="t-micro text-accent-ink">{{ TERRITORY }}</span>
        </p>
      </div>

      <div
        class="flex flex-wrap items-center gap-4 border-2 border-accent-ink bg-surface p-4 shadow-card"
      >
        <span class="flex size-11 items-center justify-center bg-accent text-on-accent">
          <BaseIcon name="verified_user" :size="24" />
        </span>
        <div class="min-w-0 flex-1 basis-64">
          <p class="t-label flex flex-wrap items-center gap-2 text-accent-ink">
            Privacy notice
            <span class="t-micro bg-accent px-2 text-on-accent">Business contacts only</span>
          </p>
          <p class="mt-1 text-[13px]">
            Save only business contact details that the business gave you or that are publicly
            displayed at its premises. Do not copy listings from third-party maps or store
            residential data.
          </p>
        </div>
      </div>

      <div class="card grid lg:grid-cols-12">
        <div class="min-w-0 border-line lg:col-span-7 lg:border-r-2">
          <section aria-label="Business details">
            <SectionHead index="01" title="Business dossier">
              <span class="t-micro text-muted">* Required fields</span>
            </SectionHead>
            <div class="grid gap-4 p-5 sm:grid-cols-2">
              <BaseField
                v-model="form.name"
                class="sm:col-span-2"
                label="Business name"
                icon="storefront"
                placeholder="e.g. Shree Sainath Restaurant"
                maxlength="80"
                required
                :error="errors.name"
              />
              <BaseField
                v-model="form.category"
                label="Industry"
                as="select"
                :options="[{ value: '', label: 'Select industry…' }, ...CATEGORIES]"
                required
                :error="errors.category"
              />
              <BaseField
                v-model="form.city"
                label="Town / industrial area"
                as="select"
                :options="[{ value: '', label: 'Select town…' }, ...CITIES]"
                required
                :error="errors.city"
              />
              <BaseField :model-value="TERRITORY" label="Union territory" icon="flag" readonly />
              <BaseField
                v-model="form.address"
                label="Address / landmark"
                placeholder="Plot 42, GIDC Phase II"
                maxlength="120"
              />
            </div>
          </section>

          <section class="border-t-2 border-line" aria-label="Requirements">
            <SectionHead index="02" title="Requirements">
              <span class="t-micro text-muted">Select all that apply</span>
            </SectionHead>
            <div class="flex flex-col gap-5 p-5">
              <fieldset>
                <legend class="t-label mb-2">Identified needs</legend>
                <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                  <button
                    v-for="need in NEEDS"
                    :key="need"
                    type="button"
                    class="press t-label flex min-h-11 items-center justify-between gap-2 border-2 border-line bg-raised px-3 text-left shadow-primary aria-pressed:bg-primary aria-pressed:text-on-primary"
                    :aria-pressed="form.needs.includes(need)"
                    @click="toggleNeed(need)"
                  >
                    {{ need }}
                    <BaseIcon :name="form.needs.includes(need) ? 'check' : 'add'" :size="16" />
                  </button>
                </div>
              </fieldset>
              <BaseField
                v-model="form.description"
                label="Opportunity and context"
                as="textarea"
                rows="4"
                counter
                :maxlength="LIMITS.description"
                placeholder="What you observed: footfall, missing website, pain points…"
              />
              <BaseField
                v-model="form.value"
                label="Estimated first pitch value (₹)"
                prefix="INR"
                inputmode="numeric"
                maxlength="12"
                placeholder="24500"
                :error="errors.value"
              />
              <details ref="assessment" class="border-2 border-line">
                <summary class="t-label cursor-pointer bg-raised px-3 py-3">
                  Assessment (optional)
                </summary>
                <div class="grid gap-4 p-4 sm:grid-cols-2">
                  <BaseField
                    v-model="form.persona"
                    label="Target customer"
                    maxlength="40"
                    placeholder="Factory staff"
                  />
                  <BaseField v-model="form.personaNote" label="Customer note" maxlength="100" />
                  <BaseField
                    v-model="form.scope"
                    label="Technical scope"
                    maxlength="40"
                    placeholder="QR menu + site"
                  />
                  <BaseField v-model="form.scopeNote" label="Scope note" maxlength="100" />
                  <BaseField
                    v-model="form.score"
                    label="Opportunity score (0–100)"
                    type="number"
                    min="0"
                    max="100"
                    :error="errors.score"
                  />
                  <BaseField v-model="form.scoreNote" label="Score note" maxlength="100" />
                </div>
              </details>
            </div>
          </section>
        </div>

        <div class="min-w-0 border-line max-lg:border-t-2 lg:col-span-5">
          <section aria-label="Contact details">
            <SectionHead index="03" title="Business contact">
              <BaseIcon name="contact_phone" class="text-muted" />
            </SectionHead>
            <div class="grid gap-4 p-5 sm:grid-cols-2">
              <p
                class="t-micro flex items-center gap-2 border-2 border-line bg-well p-2 text-muted sm:col-span-2"
              >
                <BaseIcon name="info" :size="15" class="text-accent-ink" /> Business contacts only.
                Never residential data.
              </p>
              <BaseField
                v-model="form.phone"
                label="Business phone"
                type="tel"
                placeholder="+91 98250 00000"
                :error="errors.phone"
              />
              <BaseField
                v-model="form.whatsapp"
                label="WhatsApp business"
                type="tel"
                icon="chat"
                placeholder="+91 98250 00000"
                :error="errors.whatsapp"
              />
              <BaseField
                v-model="form.contact"
                label="Contact person"
                maxlength="60"
                placeholder="e.g. Ramesh Patel"
              />
              <BaseField
                v-model="form.role"
                label="Role"
                maxlength="60"
                placeholder="e.g. Managing partner"
              />
              <BaseField
                v-model="form.email"
                class="sm:col-span-2"
                label="Business email"
                type="email"
                placeholder="contact@business.in"
                :error="errors.email"
              />
              <BaseField
                v-model="form.website"
                class="sm:col-span-2"
                label="Website"
                type="url"
                placeholder="https://"
                :error="errors.website"
              />
              <BaseField
                v-model="form.social"
                class="sm:col-span-2"
                label="Social page or listing"
                prefix="@"
                maxlength="120"
                placeholder="instagram.com/business"
              />
            </div>
          </section>

          <section class="border-t-2 border-line" aria-label="Tracking">
            <SectionHead index="04" title="Tracking" />
            <div class="grid gap-4 p-5 sm:grid-cols-2">
              <BaseField
                v-model="form.status"
                label="Lead status"
                as="select"
                required
                :options="
                  LEAD_STAGES.map((s) => ({ value: s.id, label: `${s.label} (${s.hint})` }))
                "
              />
              <BaseField v-model="form.followUp" label="Next follow-up" type="date" />
              <BaseField
                v-model="form.followUpNote"
                class="sm:col-span-2"
                label="Private follow-up note"
                note="Only you"
                as="textarea"
                rows="3"
                maxlength="200"
                placeholder="Visit on Tuesday afternoon; ask for the owner at the counter."
              />
              <BaseCheckbox
                v-model="form.priority"
                class="sm:col-span-2"
                label="Mark as high priority"
              />
            </div>
          </section>
        </div>
      </div>
    </div>

    <div class="sticky bottom-0 z-20 border-t-2 border-line bg-surface">
      <div class="shell flex flex-wrap items-center justify-between gap-3 py-2">
        <div class="flex flex-wrap items-center gap-4">
          <p v-if="dirty" class="t-label flex items-center gap-2" role="status">
            <span class="size-3 bg-accent" aria-hidden="true" />
            Unsaved changes
          </p>
          <p v-if="problems" class="t-label text-danger" role="status">
            {{ plural(problems, 'field needs attention', 'fields need attention') }}
          </p>
        </div>
        <div class="flex flex-wrap gap-3">
          <BaseButton size="sm" @click="goBack">Cancel</BaseButton>
          <BaseButton type="submit" variant="primary" size="sm" icon="save" :loading="saving">
            {{ source ? 'Update lead record' : 'Save lead record' }}
          </BaseButton>
        </div>
      </div>
    </div>
  </form>
</template>
