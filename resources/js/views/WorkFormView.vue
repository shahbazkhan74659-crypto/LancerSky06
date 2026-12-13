<script setup>
// Add a work (/library/new) and edit one (/library/<id>/edit): the same page. Errors appear only
// after Save is pressed, then follow what is filled in; what the server refuses shows under the
// matching field. Saving goes through stores/library.js.
import { computed, nextTick, onBeforeUnmount, reactive, ref, watch } from 'vue'

import WorkUpload from '@/components/library/WorkUpload.vue'
import BackLink from '@/components/ui/BackLink.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseField from '@/components/ui/BaseField.vue'
import PageStrip from '@/components/ui/PageStrip.vue'
import SectionHead from '@/components/ui/SectionHead.vue'
import SegmentedControl from '@/components/ui/SegmentedControl.vue'
import { useGoBack } from '@/composables/useGoBack'
import { useToast } from '@/composables/useToast'
import { WORK_TYPES } from '@/data/constants'
import { useLibraryStore } from '@/stores/library'
import { plural } from '@/utils/format'

const LIMIT = { title: 80, tagline: 120 }
const SCOPES = [
  { value: 'client', label: 'Client' },
  { value: 'personal', label: 'Personal' },
]
const ICONS = { logo: 'verified', thumbnail: 'image', video: 'videocam' }
const TYPES = Object.entries(WORK_TYPES).map(([value, label]) => ({
  value,
  label,
  icon: ICONS[value],
}))

const props = defineProps({ id: { type: String, default: '' } })

const store = useLibraryStore()
const toast = useToast()
const { goBack } = useGoBack({ to: { name: 'library' }, label: 'Library' })

// The work being edited; none when adding. The router has checked that the id exists.
const source = store.byId(props.id)
const number = String(store.items.indexOf(source) + 1).padStart(2, '0')
const sourceUrl = source ? source.video || source.image : ''

const form = reactive({
  scope: source?.scope ?? 'client',
  type: source?.type ?? 'logo',
  title: source?.title ?? '',
  tagline: source?.tagline ?? '',
  media: source
    ? {
        url: sourceUrl,
        isVideo: !!source.video,
        name: source.fileName ?? '',
        size: source.fileSize ?? 0,
        duration: source.duration ?? '',
      }
    : null,
})

// A video file cannot serve a logo or thumbnail, nor an image a video.
watch(
  () => form.type === 'video',
  () => (form.media = null),
)

const snapshot = () =>
  JSON.stringify([form.scope, form.type, form.title, form.tagline, form.media?.url ?? ''])
const loaded = snapshot()
const dirty = computed(() => snapshot() !== loaded)

const attempted = ref(false)
// What the server refused on the last Save, by field; cleared as soon as the form changes.
const serverErrors = ref({})
watch(
  () => [form.scope, form.type, form.title, form.tagline, form.media?.url],
  () => (serverErrors.value = {}),
)
const errors = computed(() => {
  if (!attempted.value) return {}
  const { title, tagline, file: media } = serverErrors.value
  const found = {}
  if (title) found.title = title
  if (tagline) found.tagline = tagline
  if (media) found.media = media
  if (!form.title.trim()) found.title = 'Give the work a title.'
  if (!form.tagline.trim()) found.tagline = 'Add a tagline.'
  if (!form.media) found.media = 'Add a file.'
  return found
})
const problems = computed(() => Object.keys(errors.value).length)

// A picked file is previewed from a blob: address, let go when it is no longer shown.
const letGo = (url) => url?.startsWith('blob:') && URL.revokeObjectURL(url)
watch(
  () => form.media?.url,
  (url, previous) => letGo(previous),
)
onBeforeUnmount(() => letGo(form.media?.url))

const formElement = ref(null)
const saving = ref(false)
const progress = ref(0) // how much of the upload has been sent, 0 to 1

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
  progress.value = 0
  const result = await store.save(
    source?.id ?? null,
    {
      scope: form.scope,
      type: form.type,
      title: form.title.trim(),
      tagline: form.tagline.trim(),
    },
    {
      file: form.media.file,
      duration: form.media.duration,
      onProgress: (sent) => (progress.value = sent),
    },
  )
  saving.value = false
  if (!result.ok) {
    toast.error(result.error)
    serverErrors.value = result.fieldErrors
    return showFirstProblem()
  }
  toast.success('Work saved')
  goBack()
}
</script>

<template>
  <form ref="formElement" novalidate @submit.prevent="save">
    <div class="shell flex flex-col gap-6 py-6">
      <PageStrip>
        <BackLink :fallback="{ to: { name: 'library' }, label: 'Library' }" />
        <span aria-hidden="true">/</span
        ><span class="text-success">{{ source ? `Editing ${number}` : 'New work' }}</span>
      </PageStrip>

      <div class="card flex flex-wrap items-center justify-between gap-x-6 gap-y-3 px-6 py-4">
        <div class="min-w-0">
          <h1 class="t-h1">{{ source ? 'Edit work' : 'Add work' }}</h1>
          <p class="text-muted">A logo, thumbnail or video for your portfolio.</p>
        </div>
        <p class="border-l-2 border-rule pl-6 text-right">
          <span class="t-label block text-muted">Portfolio register</span>
          <span class="t-h2 text-accent-ink">DNH</span>
        </p>
      </div>

      <div class="grid gap-6 lg:grid-cols-2">
        <section class="card">
          <SectionHead index="01" title="Work details" subtitle="What it is and who it was for.">
            <span class="t-micro text-muted">* Required fields</span>
          </SectionHead>
          <div class="flex flex-col gap-6 p-6">
            <div class="flex flex-col gap-1.5">
              <p class="t-label">Category <span class="text-danger" aria-hidden="true">*</span></p>
              <SegmentedControl v-model="form.scope" block label="Category" :options="SCOPES" />
            </div>
            <div class="flex flex-col gap-1.5">
              <p class="t-label">Type <span class="text-danger" aria-hidden="true">*</span></p>
              <SegmentedControl v-model="form.type" block label="Type" :options="TYPES" />
            </div>
            <BaseField
              v-model="form.title"
              label="Title"
              required
              counter
              :maxlength="LIMIT.title"
              placeholder="e.g. Mango Leaf Cafe logo"
              :error="errors.title"
            />
            <BaseField
              v-model="form.tagline"
              label="Tagline"
              required
              counter
              :maxlength="LIMIT.tagline"
              placeholder="e.g. A warm geometric wordmark for an independent roaster"
              :error="errors.tagline"
            />
          </div>
        </section>

        <section class="card flex flex-col">
          <SectionHead index="02" title="Upload" subtitle="One file for this work." />
          <div class="flex flex-1 flex-col p-6">
            <WorkUpload v-model="form.media" :video="form.type === 'video'" :error="errors.media" />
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
          <BaseButton size="sm" :disabled="saving" @click="goBack">Cancel</BaseButton>
          <BaseButton variant="primary" size="sm" icon="save" type="submit" :loading="saving">{{
            saving && form.media?.file ? `Uploading ${Math.round(progress * 100)}%` : 'Save work'
          }}</BaseButton>
        </div>
      </div>
    </div>
  </form>
</template>
