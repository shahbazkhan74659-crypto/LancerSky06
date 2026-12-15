<script setup>
// Add a project (/projects/new) and edit one (/projects/<id>/edit): the same page. Errors appear
// only after Save is pressed, then follow what is filled in. Saving goes through
// stores/projects.js, which keeps everything in memory for now.
import { computed, nextTick, reactive, ref, watch } from 'vue'
import { useRouter } from 'vue-router'

import BackLink from '@/components/ui/BackLink.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseCheckbox from '@/components/ui/BaseCheckbox.vue'
import BaseField from '@/components/ui/BaseField.vue'
import ConfirmDialog from '@/components/ui/ConfirmDialog.vue'
import FileDrop from '@/components/ui/FileDrop.vue'
import MarkdownEditor from '@/components/ui/MarkdownEditor.vue'
import SegmentedControl from '@/components/ui/SegmentedControl.vue'
import TagInput from '@/components/ui/TagInput.vue'
import { useGoBack } from '@/composables/useGoBack'
import { useToast } from '@/composables/useToast'
import { PROJECT_PAGE_LIMITS as LIMIT, WEB_PROJECT_STATUSES, WEB_PROJECT_TYPES } from '@/data/constants'
import { useProjectsStore } from '@/stores/projects'
import { IMAGE_TYPES, imageToDataUrl } from '@/utils/files'
import { plural } from '@/utils/format'
import * as rules from '@/utils/validators'

const props = defineProps({ id: { type: String, default: '' } })

const store = useProjectsStore()
const router = useRouter()
const toast = useToast()
const { goBack } = useGoBack({ to: { name: 'projects' }, label: 'Projects' })

const asOptions = (words) => Object.entries(words).map(([value, label]) => ({ value, label }))
const TYPES = asOptions(WEB_PROJECT_TYPES)
const STATUSES = asOptions(WEB_PROJECT_STATUSES)

// The project being edited; none when adding. The router has checked that the id exists.
const source = store.byId(props.id)

const form = reactive({
  title: source?.title ?? '',
  summary: source?.summary ?? '',
  tags: [...(source?.tags ?? [])],
  body: source?.body ?? '',
  type: source?.type ?? 'website',
  status: source?.status ?? 'progress',
  started: source?.started ?? '',
  ended: source?.ended ?? '',
  cover: source?.cover ?? '',
  liveUrl: source?.liveUrl ?? '',
  sourceUrl: source?.sourceUrl ?? '',
  featured: source?.featured ?? false,
})
const loaded = JSON.stringify(form)
const dirty = computed(() => JSON.stringify(form) !== loaded)

const unfinished = computed(() => form.status === 'progress')

const attempted = ref(false)
// What the server refused on the last Save, by field; cleared as soon as the form changes.
const serverErrors = ref({})
watch(form, () => (serverErrors.value = {}), { deep: true })
const errors = computed(() => {
  const found = {}
  if (attempted.value) Object.assign(found, {
    title: rules.required(form.title, 'Title'),
    summary: rules.required(form.summary, 'Brief'),
    started: rules.required(form.started, 'Start date'),
    liveUrl: rules.url(form.liveUrl),
    sourceUrl: rules.url(form.sourceUrl),
  })
  if (attempted.value && !unfinished.value) {
    found.ended = rules.required(form.ended, 'End date')
    // Dates are YYYY-MM-DD, so they compare as text.
    if (form.ended && form.ended < form.started) found.ended = 'End date is before the start.'
  }
  return Object.fromEntries(
    Object.entries({ ...found, ...serverErrors.value }).filter(([, message]) => message),
  )
})
const problems = computed(() => Object.keys(errors.value).length)

// `form.cover` is what the preview shows; the file itself travels with the next save.
let coverFile = null

async function setCover(file) {
  try {
    form.cover = await imageToDataUrl(file, 1280, 720)
    coverFile = file
  } catch {
    toast.error('That image could not be read')
  }
}

const formElement = ref(null)
const editor = ref(null)

async function showFirstProblem() {
  editor.value.showWrite()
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
  const result = await store.save(
    source?.id ?? null,
    {
      ...form,
      title: form.title.trim(),
      summary: form.summary.trim(),
      tags: [...form.tags],
      ended: unfinished.value ? '' : form.ended,
      liveUrl: form.liveUrl.trim(),
      sourceUrl: form.sourceUrl.trim(),
    },
    { coverFile, removeCover: !form.cover && !!source?.cover },
  )
  saving.value = false
  if (!result.ok) {
    await nextTick() // after the watcher that clears old messages
    serverErrors.value = result.fieldErrors
    toast.error(result.error)
    return showFirstProblem()
  }

  const id = result.project.id
  toast.success('Project saved')
  // Back to the project's page if that is where Edit was pressed, so Back does not repeat it.
  if (window.history.state?.back === `/projects/${id}`) router.back()
  else router.replace({ name: 'project', params: { id } })
}

const asking = ref(false)
const deleting = ref(false)
async function confirmDelete() {
  if (deleting.value) return
  deleting.value = true
  const result = await store.remove(source.id)
  deleting.value = false
  if (!result.ok) return toast.error(result.error)
  asking.value = false
  await router.replace({ name: 'projects' })
  toast.success('Project deleted')
}
</script>

<template>
  <form ref="formElement" novalidate @submit.prevent="save">
    <div class="shell flex flex-col gap-6 py-6">
      <div class="flex flex-wrap items-center justify-between gap-3 border-b-2 border-line pb-4">
        <div class="flex items-center gap-4">
          <span class="t-label"
            ><BackLink :fallback="{ to: { name: 'projects' }, label: 'Projects' }"
          /></span>
          <h1 class="t-h1">{{ source ? 'Edit project' : 'Add project' }}</h1>
        </div>
        <p class="t-micro flex items-center gap-2 text-muted" role="status">
          <span class="size-2.5" :class="dirty ? 'bg-accent' : 'bg-success'" aria-hidden="true" />
          {{ dirty ? 'Unsaved changes' : source ? 'No changes' : 'Not saved yet' }}
        </p>
      </div>

      <div class="grid gap-6 lg:grid-cols-12">
        <div class="flex min-w-0 flex-col gap-6 lg:col-span-8">
          <section class="card" aria-labelledby="basics-card">
            <div class="card-head">
              <h2 id="basics-card" class="t-h3">Basics</h2>
              <span class="t-micro text-muted">* Required fields</span>
            </div>
            <div class="flex flex-col gap-5 p-5">
              <BaseField
                v-model="form.title"
                class="[&_.control]:text-xl!"
                label="Title"
                required
                counter
                :maxlength="LIMIT.title"
                placeholder="e.g. Saffron & Stone Bistro"
                :error="errors.title"
              />
              <BaseField
                v-model="form.summary"
                label="Brief"
                as="textarea"
                rows="3"
                required
                counter
                :maxlength="LIMIT.summary"
                placeholder="What the project does, who it is for and the result"
                hint="Shown on the list and at the top of the project page"
                :error="errors.summary"
              />
              <TagInput
                v-model="form.tags"
                label="Technologies"
                noun="technologies"
                placeholder="e.g. Laravel"
                :max="LIMIT.tags"
              />
            </div>
          </section>

          <MarkdownEditor
            ref="editor"
            class="grow"
            v-model="form.body"
            title="Explanation"
            label="Project explanation in Markdown"
            :maxlength="LIMIT.body"
            placeholder="## Overview"
            :error="errors.body"
            hint="H2 headings become the On this page list."
          />
        </div>

        <div class="flex min-w-0 flex-col gap-6 lg:col-span-4">
          <section class="card" aria-labelledby="classification-card">
            <div class="card-head">
              <h2 id="classification-card" class="t-h3">Classification</h2>
            </div>
            <div class="flex flex-col gap-5 p-5">
              <div class="flex flex-col gap-1.5">
                <p class="t-label">Category <span class="text-danger" aria-hidden="true">*</span></p>
                <SegmentedControl v-model="form.type" block label="Category" :options="TYPES" />
              </div>
              <div class="flex flex-col gap-1.5">
                <p class="t-label">Status <span class="text-danger" aria-hidden="true">*</span></p>
                <SegmentedControl v-model="form.status" block label="Status" :options="STATUSES" />
              </div>
              <div class="grid gap-4 sm:grid-cols-2">
                <BaseField
                  v-model="form.started"
                  label="Start date"
                  type="date"
                  required
                  :error="errors.started"
                />
                <BaseField
                  v-if="unfinished"
                  model-value="Present"
                  label="End date"
                  disabled
                />
                <BaseField
                  v-else
                  v-model="form.ended"
                  label="End date"
                  type="date"
                  required
                  :min="form.started"
                  :error="errors.ended"
                />
              </div>
            </div>
          </section>

          <section class="card" aria-labelledby="screenshot-card">
            <div class="card-head">
              <h2 id="screenshot-card" class="t-h3">Screenshot</h2>
              <button
                v-if="form.cover"
                type="button"
                class="t-micro py-1 text-danger underline"
                @click="form.cover = ''"
              >
                Remove
              </button>
            </div>
            <div class="flex flex-col gap-3 p-5">
              <img
                v-if="form.cover"
                :src="form.cover"
                alt="Screenshot preview"
                class="aspect-video w-full border-2 border-line object-cover"
              />
              <p
                v-else
                class="t-micro flex aspect-video items-center justify-center border-2 border-line bg-raised text-muted"
              >
                No screenshot
              </p>
              <FileDrop
                :label="form.cover ? 'Replace image' : 'Add image'"
                hint="JPG or PNG up to 2 MB, 16:9 works best"
                :types="IMAGE_TYPES"
                @select="setCover"
              />
              <p v-if="errors.cover" class="t-micro text-danger" role="alert">{{ errors.cover }}</p>
            </div>
          </section>

          <section class="card" aria-labelledby="links-card">
            <div class="card-head"><h2 id="links-card" class="t-h3">Links</h2></div>
            <div class="flex flex-col gap-5 p-5">
              <BaseField
                v-model="form.liveUrl"
                label="Live site link"
                type="url"
                icon="language"
                placeholder="https://example.com"
                :error="errors.liveUrl"
              />
              <BaseField
                v-model="form.sourceUrl"
                label="Source code link"
                type="url"
                icon="code"
                placeholder="https://github.com/name/repository"
                :error="errors.sourceUrl"
              />
            </div>
          </section>

          <section class="card" aria-labelledby="featured-card">
            <div class="card-head"><h2 id="featured-card" class="t-h3">Featured</h2></div>
            <div class="flex flex-col gap-2 p-5">
              <BaseCheckbox v-model="form.featured" label="Feature this project" />
              <p class="text-xs text-subtle">
                Shown large at the top of Projects. Only one project can be featured.
              </p>
            </div>
          </section>
        </div>
      </div>
    </div>

    <div class="sticky bottom-0 z-20 border-t-2 border-line bg-surface">
      <div class="shell flex flex-wrap items-center justify-between gap-3 py-2">
        <div class="flex flex-wrap items-center gap-4">
          <BaseButton v-if="source" variant="danger" size="sm" icon="delete" @click="asking = true"
            >Delete project</BaseButton
          >
          <p v-if="problems" class="t-label text-danger" role="status">
            {{ plural(problems, 'field needs attention', 'fields need attention') }}
          </p>
        </div>
        <div class="ml-auto flex flex-wrap gap-3">
          <BaseButton size="sm" @click="goBack">Cancel</BaseButton>
          <BaseButton variant="primary" size="sm" icon="save" type="submit" :loading="saving"
            >Save project</BaseButton
          >
        </div>
      </div>
    </div>

    <ConfirmDialog
      :open="asking"
      :title="`Delete ${source?.title}?`"
      message="The project, its screenshot, likes and comments are deleted. This cannot be undone."
      :busy="deleting"
      @confirm="confirmDelete"
      @cancel="asking = false"
    />
  </form>
</template>
