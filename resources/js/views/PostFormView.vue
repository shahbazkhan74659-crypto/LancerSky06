<script setup>
// Write a post (/blog/new) and edit one (/blog/<id>/edit). Writing is on the left, the settings
// on the right, and the actions on a bar at the bottom. Errors appear only after a save is
// tried, then follow what is typed. Posts are saved on the server (stores/posts.js).
import { computed, nextTick, reactive, ref, watch } from 'vue'
import { useRouter } from 'vue-router'

import BackLink from '@/components/ui/BackLink.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseField from '@/components/ui/BaseField.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import ConfirmDialog from '@/components/ui/ConfirmDialog.vue'
import FileDrop from '@/components/ui/FileDrop.vue'
import SegmentedControl from '@/components/ui/SegmentedControl.vue'
import TagInput from '@/components/ui/TagInput.vue'
import { useClipboard } from '@/composables/useClipboard'
import { useToast } from '@/composables/useToast'
import { LIMITS, POST_SECTIONS } from '@/data/constants'
import { usePostsStore } from '@/stores/posts'
import { formatDate, formatDateTime, toISODate } from '@/utils/dates'
import { IMAGE_TYPES, imageToDataUrl } from '@/utils/files'
import { codeToCopy, renderMarkdown, textStats } from '@/utils/markdown'
import * as rules from '@/utils/validators'

const props = defineProps({ id: { type: String, default: '' } })

const store = usePostsStore()
const router = useRouter()
const toast = useToast()
const copy = useClipboard()

function onPreviewClick(event) {
  const code = codeToCopy(event)
  if (code !== null) copy(code, 'Code copied')
}

// The post being edited; none when writing a new one. The router has checked that it exists.
const post = computed(() => (props.id ? store.byId(props.id) : undefined))

function initial() {
  const source = post.value
  return {
    title: source?.title ?? '',
    subtitle: source?.subtitle ?? '',
    excerpt: source?.excerpt ?? '',
    body: source?.body ?? '',
    section: source?.section ?? 'case',
    status: source?.status ?? 'draft',
    date: source?.date ?? toISODate(),
    tags: [...(source?.tags ?? [])],
    cover: source?.cover ?? '',
    metric: source?.metric ?? '',
  }
}
const form = reactive(initial())
const loaded = ref(JSON.stringify(form))
const dirty = computed(() => JSON.stringify(form) !== loaded.value)

const savedLabel = computed(() => {
  if (dirty.value) return 'Unsaved changes'
  if (!post.value) return 'Not saved yet'
  return post.value.updatedAt
    ? `Saved ${formatDateTime(post.value.updatedAt)}`
    : `Posted ${formatDate(post.value.date)}`
})

// A title and a date are always needed; a published post also needs a body and an excerpt.
const attempted = ref('') // '' until a save is tried, then the status that was asked for
function validate(status) {
  const publishing = status === 'published'
  return rules.collectErrors({
    title: rules.required(form.title, 'Title'),
    date: rules.required(form.date, 'Date'),
    body: publishing ? rules.required(form.body, 'Body') : '',
    excerpt: publishing ? rules.required(form.excerpt, 'Excerpt') : '',
  })
}
// What the server refused, shown until the form changes.
const serverErrors = ref({})
watch(form, () => (serverErrors.value = {}), { deep: true })
const errors = computed(() => ({
  ...(attempted.value ? validate(attempted.value) : {}),
  ...serverErrors.value,
}))

// ----- The body: Markdown toolbar and preview -----

const mode = ref('write')
const bodyElement = ref(null)
const preview = computed(() => renderMarkdown(form.body).html)
const stats = computed(() => textStats(form.body))

// `line` goes before each selected line; `wrap` goes around the selection.
const TOOL_GROUPS = [
  [
    { label: 'Heading 2', text: 'H2', line: '## ' },
    { label: 'Heading 3', text: 'H3', line: '### ' },
  ],
  [
    { label: 'Bold', icon: 'format_bold', wrap: ['**', '**'] },
    { label: 'Italic', icon: 'format_italic', wrap: ['*', '*'] },
  ],
  [
    { label: 'Bulleted list', icon: 'format_list_bulleted', line: '- ' },
    { label: 'Numbered list', icon: 'format_list_numbered', line: '1. ' },
    { label: 'Quote', icon: 'format_quote', line: '> ' },
  ],
  [
    { label: 'Code block', icon: 'code', wrap: ['\n```\n', '\n```\n'] },
    { label: 'Link', icon: 'link', wrap: ['[', '](https://)'] },
  ],
]

async function apply(tool) {
  const element = bodyElement.value
  const { selectionStart: start, selectionEnd: end } = element
  let from = start
  let insert
  if (tool.line) {
    from = start ? form.body.lastIndexOf('\n', start - 1) + 1 : 0
    insert = form.body
      .slice(from, end)
      .split('\n')
      .map((line) => tool.line + line)
      .join('\n')
  } else {
    insert = tool.wrap[0] + form.body.slice(start, end) + tool.wrap[1]
  }
  form.body = form.body.slice(0, from) + insert + form.body.slice(end)
  await nextTick()
  const caret = from + insert.length - (tool.wrap ? tool.wrap[1].length : 0)
  element.focus()
  element.setSelectionRange(caret, caret)
}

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

function removeCover() {
  form.cover = ''
  coverFile = null
}

// ----- Saving and deleting -----

const root = ref(null)

async function showFirstProblem() {
  mode.value = 'write' // the body's message is under the editor
  await nextTick()
  const first = root.value.querySelector('[aria-invalid="true"]')
  first?.focus({ preventScroll: true })
  first?.scrollIntoView({ block: 'center' })
}

/** True when the form can be saved with this status; otherwise points at what is missing. */
function ready(status) {
  attempted.value = status
  if (!Object.keys(validate(status)).length) return true
  toast.error('Fill in the highlighted fields')
  showFirstProblem()
  return false
}

const busy = ref(false)

async function save(status) {
  if (busy.value || !ready(status)) return
  const before = form.status
  form.status = status
  const sent = { ...form, tags: [...form.tags] }
  const file = coverFile

  busy.value = true
  const result = await store.save(
    props.id,
    {
      ...sent,
      title: sent.title.trim(),
      excerpt: sent.excerpt.trim() || sent.subtitle.trim().slice(0, LIMITS.excerpt),
    },
    { coverFile: file, removeCover: !sent.cover && !!post.value?.cover },
  )
  busy.value = false

  if (!result.ok) {
    form.status = before
    await nextTick() // after the watcher that clears old messages
    serverErrors.value = result.fieldErrors
    toast.error(result.error)
    showFirstProblem()
    return
  }

  // Take what the server kept, but not over anything typed while it was saving.
  const saved = result.post
  for (const key of Object.keys(sent)) {
    if (JSON.stringify(form[key]) === JSON.stringify(sent[key])) {
      form[key] = key === 'tags' ? [...saved.tags] : saved[key]
      sent[key] = form[key]
    }
  }
  if (coverFile === file) coverFile = null
  loaded.value = JSON.stringify(sent)

  toast.success(status === 'published' ? 'Post published to your archive' : 'Draft saved')
  if (status === 'published') router.replace({ name: 'post', params: { id: saved.id } })
  else if (!props.id) router.replace({ name: 'post-edit', params: { id: saved.id } })
}

const isPublished = computed(() => post.value?.status === 'published')
const asking = ref('') // '', 'publish' or 'delete'

function onPrimary() {
  if (isPublished.value) return save('published')
  if (ready('published')) asking.value = 'publish'
}

async function onConfirm() {
  const action = asking.value
  asking.value = ''
  if (action === 'publish') return save('published')
  const id = props.id
  if (id) {
    if (busy.value) return
    busy.value = true
    const result = await store.remove(id)
    busy.value = false
    if (!result.ok) return toast.error(result.error)
  }
  await router.replace({ name: 'blog' })
  toast.success(id ? 'Post deleted' : 'Post discarded')
}

const sectionOptions = Object.entries(POST_SECTIONS).map(([value, label]) => ({ value, label }))
</script>

<template>
  <form ref="root" novalidate @submit.prevent>
    <div class="shell flex flex-col gap-6 py-6">
      <div class="flex flex-wrap items-center justify-between gap-3 border-b-2 border-line pb-4">
        <div class="flex items-center gap-4">
          <span class="t-label"><BackLink :fallback="{ to: { name: 'blog' }, label: 'Blog' }" /></span>
          <h1 class="t-h1">{{ id ? 'Edit post' : 'Write post' }}</h1>
        </div>
        <p class="t-micro flex items-center gap-2 text-muted" role="status">
          <span class="size-2.5" :class="dirty ? 'bg-accent' : 'bg-success'" aria-hidden="true" />
          {{ savedLabel }}
        </p>
      </div>

      <div class="grid items-start gap-6 lg:grid-cols-12">
        <div class="flex min-w-0 flex-col gap-6 lg:col-span-8">
          <section class="card" aria-labelledby="headline-card">
            <div class="card-head"><h2 id="headline-card" class="t-h3">Headline</h2></div>
            <div class="flex flex-col gap-5 p-5">
              <BaseField
                v-model="form.title"
                class="[&_.control]:text-xl!"
                label="Title"
                required
                counter
                maxlength="120"
                placeholder="Write a clear headline for your post"
                :error="errors.title"
              />
              <BaseField
                v-model="form.subtitle"
                label="Subtitle"
                counter
                maxlength="180"
                placeholder="One line that frames the work"
                :error="errors.subtitle"
              />
            </div>
          </section>

          <section class="card" aria-labelledby="body-card">
            <div class="card-head">
              <h2 id="body-card" class="t-h3">Body</h2>
              <SegmentedControl
                v-model="mode"
                label="Editor mode"
                :options="[
                  { value: 'write', label: 'Write', icon: 'edit_note' },
                  { value: 'preview', label: 'Preview', icon: 'visibility' },
                ]"
              />
            </div>

            <div
              v-show="mode === 'write'"
              class="flex flex-wrap items-center gap-y-2 border-b-2 border-line px-5 py-2.5"
              role="toolbar"
              aria-label="Markdown formatting"
            >
              <div
                v-for="(group, index) in TOOL_GROUPS"
                :key="index"
                class="mr-3 flex gap-1 border-line pr-3 not-last:border-r-2"
              >
                <button
                  v-for="tool in group"
                  :key="tool.label"
                  type="button"
                  class="t-label flex size-9 items-center justify-center border-2 border-line hover:bg-raised"
                  :title="tool.label"
                  :aria-label="tool.label"
                  @click="apply(tool)"
                >
                  <BaseIcon v-if="tool.icon" :name="tool.icon" :size="18" />
                  <template v-else>{{ tool.text }}</template>
                </button>
              </div>
            </div>

            <div class="p-5">
              <div v-show="mode === 'write'" class="flex flex-col gap-1.5">
                <label for="post-body" class="sr-only">Post body in Markdown</label>
                <textarea
                  id="post-body"
                  ref="bodyElement"
                  v-model="form.body"
                  class="control min-h-[30rem] font-mono! text-sm!"
                  maxlength="20000"
                  placeholder="## First section"
                  :aria-invalid="!!errors.body"
                />
                <p v-if="errors.body" class="t-micro text-danger" role="alert">{{ errors.body }}</p>
              </div>
              <div v-if="mode === 'preview'" class="min-h-[30rem]">
                <div v-if="form.body.trim()" class="post-prose mx-auto max-w-[70ch]" v-html="preview" @click="onPreviewClick" />
                <p v-else class="text-muted">Nothing to preview yet.</p>
              </div>
            </div>

            <p class="t-micro border-t-2 border-line bg-raised px-5 py-2.5 text-muted">
              {{ stats.words }} words · {{ stats.characters }} characters · {{ stats.minutes }} min
              read
            </p>
          </section>
        </div>

        <div class="flex min-w-0 flex-col gap-6 lg:col-span-4">
          <section class="card" aria-labelledby="publishing-card">
            <div class="card-head"><h2 id="publishing-card" class="t-h3">Publishing</h2></div>
            <div class="flex flex-col gap-5 p-5">
              <div class="flex flex-col gap-1.5">
                <p class="t-label">Status</p>
                <SegmentedControl
                  v-model="form.status"
                  block
                  label="Status"
                  :options="[
                    { value: 'draft', label: 'Draft' },
                    { value: 'published', label: 'Published' },
                  ]"
                />
              </div>
              <BaseField
                v-model="form.section"
                label="Category"
                as="select"
                :options="sectionOptions"
                :error="errors.section"
              />
              <BaseField
                v-model="form.date"
                label="Post date"
                type="date"
                required
                :error="errors.date"
              />
            </div>
          </section>

          <section class="card" aria-labelledby="cover-card">
            <div class="card-head"><h2 id="cover-card" class="t-h3">Cover image</h2></div>
            <div class="flex flex-col gap-3 p-5">
              <img
                v-if="form.cover"
                :src="form.cover"
                alt="Cover preview"
                class="aspect-video w-full border-2 border-line object-cover"
              />
              <p
                v-else
                class="t-micro flex aspect-video items-center justify-center border-2 border-line bg-raised text-muted"
              >
                No cover image
              </p>
              <FileDrop
                :label="form.cover ? 'Replace image' : 'Add image'"
                hint="JPG or PNG up to 2 MB"
                :types="IMAGE_TYPES"
                @select="setCover"
              />
              <button
                v-if="form.cover"
                type="button"
                class="t-micro self-start py-1 text-danger underline"
                @click="removeCover"
              >
                Remove
              </button>
              <p v-if="errors.cover" class="t-micro text-danger" role="alert">{{ errors.cover }}</p>
            </div>
          </section>

          <section class="card" aria-labelledby="listing-card">
            <div class="card-head"><h2 id="listing-card" class="t-h3">Listing details</h2></div>
            <div class="flex flex-col gap-5 p-5">
              <BaseField
                v-model="form.excerpt"
                label="Excerpt"
                as="textarea"
                rows="3"
                counter
                :maxlength="LIMITS.excerpt"
                hint="Shown on the Blog page"
                placeholder="A brief summary for the post's card"
                :error="errors.excerpt"
              />
              <TagInput v-model="form.tags" label="Tags" :max="6" />
              <p v-if="errors.tags" class="t-micro text-danger" role="alert">{{ errors.tags }}</p>
              <BaseField
                v-model="form.metric"
                label="Key result"
                counter
                maxlength="40"
                placeholder="e.g. 100% margin kept"
                :error="errors.metric"
              />
            </div>
          </section>
        </div>
      </div>
    </div>

    <div class="sticky bottom-0 z-20 border-t-2 border-line bg-surface">
      <div class="shell flex flex-wrap items-center justify-between gap-3 py-2">
        <BaseButton
          variant="danger"
          size="sm"
          icon="delete"
          :disabled="busy"
          @click="asking = 'delete'"
          >{{
          id ? 'Delete post' : 'Discard post'
        }}</BaseButton>
        <div class="flex flex-wrap gap-3">
          <BaseButton size="sm" icon="save" :loading="busy" @click="save('draft')">Save draft</BaseButton>
          <BaseButton
            variant="primary"
            size="sm"
            icon="send_and_archive"
            :disabled="busy"
            @click="onPrimary"
            >{{ isPublished ? 'Save changes' : 'Publish' }}</BaseButton
          >
        </div>
      </div>
    </div>

    <ConfirmDialog
      :open="!!asking"
      :title="asking === 'publish' ? 'Publish post?' : id ? 'Delete post?' : 'Discard post?'"
      :message="
        asking === 'publish'
          ? 'It will show as published in your private archive.'
          : 'This cannot be undone.'
      "
      :confirm-label="asking === 'publish' ? 'Publish' : id ? 'Delete post' : 'Discard'"
      :confirm-variant="asking === 'publish' ? 'primary' : 'dangerSolid'"
      @confirm="onConfirm"
      @cancel="asking = ''"
    />
  </form>
</template>
