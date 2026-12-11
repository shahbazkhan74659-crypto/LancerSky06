<script setup>
// Add a service (/services/new) and edit one (/services/<id>/edit). The pitch message has a live
// preview on the right, with the pitch's variables filled from the newest open lead. Errors appear only
// after Save is pressed, then follow what is typed; what the server refuses shows under the
// matching field. Save writes to the server through the services store.
import { computed, nextTick, reactive, ref, watch } from 'vue'
import { RouterLink, useRouter } from 'vue-router'

import { PITCH_VARIABLES, fillPitch } from '@/components/services/pitch'
import {
  SERVICE_LIMITS,
  newPoint,
  serviceFromForm,
  validateService,
} from '@/components/services/serviceForm'
import BackLink from '@/components/ui/BackLink.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseChip from '@/components/ui/BaseChip.vue'
import BaseField from '@/components/ui/BaseField.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import PageStrip from '@/components/ui/PageStrip.vue'
import SectionHead from '@/components/ui/SectionHead.vue'
import SegmentedControl from '@/components/ui/SegmentedControl.vue'
import TagInput from '@/components/ui/TagInput.vue'
import { useClipboard } from '@/composables/useClipboard'
import { useGoBack } from '@/composables/useGoBack'
import { useToast } from '@/composables/useToast'
import { TERRITORY } from '@/data/constants'
import { useLeadsStore } from '@/stores/leads'
import { useProfileStore } from '@/stores/profile'
import { useServicesStore } from '@/stores/services'
import { plural } from '@/utils/format'

const props = defineProps({ id: { type: String, default: '' } })

const store = useServicesStore()
const profileStore = useProfileStore()
const router = useRouter()
const { goBack } = useGoBack({ to: { name: 'services' }, label: 'Services' })
const copy = useClipboard()
const toast = useToast()

// The service being edited; none when adding. The router has checked that the id exists.
const source = computed(() => store.byId(props.id))
const number = computed(() => String(store.indexOf(props.id) + 1).padStart(2, '0'))

/** The form's starting values: blank (with the least number of key points) or a copy. */
function initial() {
  const entry = source.value
  const points = entry?.points?.length
    ? entry.points.map((text) => newPoint(text))
    : Array.from({ length: SERVICE_LIMITS.pointsMin }, () => newPoint())
  return {
    title: entry?.title ?? '',
    summary: entry?.summary ?? '',
    tags: [...(entry?.tags ?? [])],
    description: entry?.description ?? '',
    points,
    solution: entry?.solution ?? '',
    hook: entry?.hook ?? '',
    pitch: entry?.pitch ?? '',
  }
}
const form = reactive(initial())

// The form as it was loaded or last saved, to tell whether anything has been typed since.
const snapshot = () => JSON.stringify(form, (key, value) => (key === 'id' ? undefined : value))
const loaded = ref(snapshot())
const dirty = computed(() => snapshot() !== loaded.value)

const attempted = ref(false)
// What the server refused on the last Save, by field; cleared as soon as the form changes.
const serverErrors = ref({})
const errors = computed(() => ({
  ...(attempted.value ? validateService(form) : {}),
  ...serverErrors.value,
}))
const problems = computed(() => Object.keys(errors.value).length)
const saving = ref(false)
watch(form, () => (serverErrors.value = {}), { deep: true })

const formElement = ref(null)

function addPoint() {
  if (form.points.length < SERVICE_LIMITS.pointsMax) form.points.push(newPoint())
}
function removePoint(index) {
  form.points.splice(index, 1)
}

async function showFirstProblem() {
  await nextTick()
  const first = formElement.value.querySelector('[aria-invalid="true"], [data-invalid]')
  first?.focus({ preventScroll: true })
  first?.scrollIntoView({ block: 'center' })
}

async function save() {
  if (saving.value) return
  attempted.value = true
  if (problems.value) return showFirstProblem()

  saving.value = true
  const result = await store.save(source.value?.id ?? null, serviceFromForm(form))
  saving.value = false
  if (!result.ok) {
    toast.error(result.error)
    serverErrors.value = result.fieldErrors
    return showFirstProblem()
  }
  loaded.value = snapshot()
  toast.success('Service saved')
  router.replace({ name: 'service-detail', params: { id: result.id } })
}

// The preview: the pitch as a lead would get it, WhatsApp or plain email.
const channel = ref('whatsapp')
const leads = useLeadsStore()
leads.load()
const lead = computed(() => leads.open[0])
const message = computed(() => fillPitch(form.pitch, lead.value, profileStore.profile))
const preview = computed(() =>
  channel.value === 'email'
    ? `Subject: ${form.title.trim() || 'Proposal'}\n\n${message.value}`
    : message.value,
)
</script>

<template>
  <form ref="formElement" novalidate @submit.prevent>
    <div class="shell flex flex-col gap-6 py-6">
      <PageStrip>
        <BackLink :fallback="{ to: { name: 'services' }, label: 'Services' }" />
        <span aria-hidden="true">/</span
        ><span class="text-success">{{ source ? `Editing ${number}` : 'New draft' }}</span>
        <template #end>
          <RouterLink
            v-if="source"
            :to="{ name: 'service-new' }"
            class="t-micro py-1 text-link underline"
            >+ Add blank service</RouterLink
          >
        </template>
      </PageStrip>

      <div class="card flex flex-wrap items-center justify-between gap-x-4 gap-y-2 px-5 py-2.5">
        <div class="min-w-0">
          <h1 class="t-h2">{{ source ? 'Edit service proposition' : 'New service proposition' }}</h1>
          <p class="text-sm text-muted">Set the delivery scope, tags and your outreach message.</p>
        </div>
        <p class="border-l-2 border-line pl-4 text-right">
          <span class="t-micro block text-muted">Service register</span>
          <span class="t-micro text-accent-ink">{{ TERRITORY }}</span>
        </p>
      </div>

      <div class="grid items-start gap-6 lg:grid-cols-2">
        <section class="card">
          <SectionHead index="01" title="Service details" subtitle="What you offer and how it is shown.">
            <span class="t-micro text-muted">* Required fields</span>
          </SectionHead>
          <div class="flex flex-col gap-5 p-5">
            <BaseField
              v-model="form.title"
              label="Service title"
              required
              counter
              :maxlength="SERVICE_LIMITS.title"
              placeholder="e.g. Single-page WhatsApp menu"
              :error="errors.title"
              hint="A clear name shown in your catalogue."
            />
            <BaseField
              v-model="form.summary"
              label="Short summary"
              required
              counter
              :maxlength="SERVICE_LIMITS.summary"
              placeholder="One sentence for quick scanning."
              :error="errors.summary"
            />
            <TagInput
              v-model="form.tags"
              label="Tags"
              :max="SERVICE_LIMITS.tags"
              :error="errors.tags"
            />
            <BaseField
              v-model="form.description"
              label="Description"
              as="textarea"
              rows="3"
              required
              counter
              :maxlength="SERVICE_LIMITS.description"
              placeholder="Explain the service in about three lines."
              :error="errors.description"
              hint="Shown as three lines on the services list."
            />

            <fieldset class="flex flex-col gap-3" :data-invalid="errors.points ? '' : undefined">
              <legend class="t-label mb-1 flex w-full items-center justify-between">
                <span>Key points <span class="text-danger" aria-hidden="true">*</span></span>
                <span class="t-micro text-muted"
                  >{{ form.points.length }} / {{ SERVICE_LIMITS.pointsMax }}</span
                >
              </legend>
              <div v-for="(point, index) in form.points" :key="point.id" class="flex gap-2">
                <BaseField
                  v-model="point.text"
                  :label="`Key point ${index + 1}`"
                  hide-label
                  class="min-w-0 flex-1"
                  :maxlength="SERVICE_LIMITS.point"
                  :placeholder="
                    index === 0 ? 'e.g. Goes live in 48 hours' : `Key point ${index + 1}`
                  "
                />
                <button
                  type="button"
                  class="flex size-11 shrink-0 items-center justify-center border-2 border-line bg-raised text-muted hover:text-danger disabled:cursor-not-allowed disabled:opacity-40"
                  :disabled="form.points.length === 1"
                  :aria-label="`Remove key point ${index + 1}`"
                  @click="removePoint(index)"
                >
                  <BaseIcon name="close" :size="16" />
                </button>
              </div>
              <button
                type="button"
                class="t-label flex min-h-11 items-center justify-center gap-2 border-2 border-dashed border-line px-4 text-link hover:bg-raised disabled:cursor-not-allowed disabled:opacity-40"
                :disabled="form.points.length >= SERVICE_LIMITS.pointsMax"
                @click="addPoint"
              >
                <BaseIcon name="add" :size="18" /> Add key point
              </button>
              <p v-if="errors.points" class="t-micro text-danger" role="alert">
                {{ errors.points }}
              </p>
              <p v-else class="text-xs text-muted">
                Add at least {{ SERVICE_LIMITS.pointsMin }} short lines. They show as bullets.
              </p>
            </fieldset>

            <BaseField
              v-model="form.solution"
              label="What you deliver"
              as="textarea"
              rows="3"
              counter
              :maxlength="SERVICE_LIMITS.solution"
              hint="Optional. Shown on the service's page."
            />
            <BaseField
              v-model="form.hook"
              label="Outreach hook"
              counter
              :maxlength="SERVICE_LIMITS.hook"
              hint="Optional. One line that opens the conversation."
            />
            <BaseField
              v-model="form.pitch"
              label="Pitch message"
              as="textarea"
              rows="9"
              required
              counter
              :maxlength="SERVICE_LIMITS.pitch"
              :error="errors.pitch"
              :hint="`Variables: ${PITCH_VARIABLES.join(', ')}`"
            />
            <div class="flex gap-3 bg-plinth p-4 text-plinth-ink">
              <BaseIcon name="verified_user" :size="24" />
              <p>
                <span class="t-label block">Keep promises clear</span>
                <span class="text-[13px] text-plinth-muted"
                  >State exactly what is included and any recurring costs before the client
                  agrees.</span
                >
              </p>
            </div>
          </div>
        </section>

        <section class="card lg:sticky lg:top-20" aria-labelledby="preview">
          <SectionHead
            id="preview"
            title="Live outreach preview"
            icon="outgoing_mail"
            subtitle="How the message looks when pasted."
          >
            <span class="size-2.5 bg-success" aria-hidden="true" />
          </SectionHead>
          <div class="flex flex-col gap-4 p-5">
            <SegmentedControl
              v-model="channel"
              block
              label="Preview format"
              :options="[
                { value: 'whatsapp', label: 'WhatsApp', icon: 'chat' },
                { value: 'email', label: 'Plain email', icon: 'mail' },
              ]"
            />
            <div class="border-2 border-line bg-well">
              <p
                class="t-micro flex items-center justify-between gap-2 border-b-2 border-line bg-raised px-3 py-2"
              >
                <span>{{ channel === 'email' ? 'Email draft' : 'WhatsApp message' }}</span>
                <span class="text-muted">{{ lead?.name ?? 'No lead yet' }}</span>
              </p>
              <p
                class="m-3 min-h-48 border-2 border-line bg-surface p-4 font-display text-sm whitespace-pre-line shadow-primary"
              >
                {{ preview.trim() ? preview : 'Your message preview appears here.' }}
              </p>
              <p class="t-micro flex flex-wrap items-center justify-between gap-2 px-3 pb-3 text-muted">
                <span class="flex items-center gap-1"
                  ><BaseIcon name="check_circle" :size="15" class="text-success" />
                  {{ plural(preview.length, 'character') }}</span
                >
                <BaseChip>UTF-8 text</BaseChip>
              </p>
            </div>
            <BaseButton
              variant="accent"
              size="lg"
              icon="content_copy"
              block
              :disabled="!form.pitch.trim()"
              @click="copy(preview, 'Message copied')"
              >Copy to clipboard</BaseButton
            >
            <p class="flex gap-3 border-2 border-line bg-raised p-3 text-[13px] text-muted">
              <BaseIcon name="info" class="text-link" /> Messages are sent from your own phone or
              email. LancerSky never sends them for you.
            </p>
          </div>
        </section>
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
          <BaseButton variant="primary" size="sm" icon="save" :loading="saving" @click="save"
            >Save service</BaseButton
          >
        </div>
      </div>
    </div>
  </form>
</template>
