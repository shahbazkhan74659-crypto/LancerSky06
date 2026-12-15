<script setup>
// A card for writing Markdown: a toolbar, a Write / Preview switch and the counts. Used for a
// blog post's body and a project's explanation.
import { computed, nextTick, ref, useId } from 'vue'

import BaseIcon from '@/components/ui/BaseIcon.vue'
import SegmentedControl from '@/components/ui/SegmentedControl.vue'
import { useClipboard } from '@/composables/useClipboard'
import { codeToCopy, renderMarkdown, textStats } from '@/utils/markdown'

const model = defineModel({ type: String, required: true })
defineProps({
  title: { type: String, required: true },
  // Read out for the text box.
  label: { type: String, required: true },
  placeholder: { type: String, default: '' },
  hint: { type: String, default: '' },
  error: { type: String, default: '' },
  maxlength: { type: Number, default: 20000 },
})

const id = useId()
const copy = useClipboard()
const mode = ref('write')
const element = ref(null)
const preview = computed(() => renderMarkdown(model.value).html)
const stats = computed(() => textStats(model.value))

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
  const box = element.value
  const { selectionStart: start, selectionEnd: end } = box
  const text = model.value
  let from = start
  let insert
  if (tool.line) {
    from = start ? text.lastIndexOf('\n', start - 1) + 1 : 0
    insert = text
      .slice(from, end)
      .split('\n')
      .map((line) => tool.line + line)
      .join('\n')
  } else {
    insert = tool.wrap[0] + text.slice(start, end) + tool.wrap[1]
  }
  model.value = text.slice(0, from) + insert + text.slice(end)
  await nextTick()
  const caret = from + insert.length - (tool.wrap ? tool.wrap[1].length : 0)
  box.focus()
  box.setSelectionRange(caret, caret)
}

function onPreviewClick(event) {
  const code = codeToCopy(event)
  if (code !== null) copy(code, 'Code copied')
}

// The message for the text is under the editor, so a form shows that side before pointing at it.
defineExpose({ showWrite: () => (mode.value = 'write') })
</script>

<template>
  <section class="card flex flex-col" :aria-labelledby="`${id}-title`">
    <div class="card-head">
      <h2 :id="`${id}-title`" class="t-h3">{{ title }}</h2>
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

    <div class="flex grow flex-col p-5">
      <div v-show="mode === 'write'" class="flex grow flex-col gap-1.5">
        <label :for="id" class="sr-only">{{ label }}</label>
        <textarea
          :id="id"
          ref="element"
          v-model="model"
          class="control min-h-[30rem] grow font-mono! text-sm!"
          :maxlength="maxlength"
          :placeholder="placeholder"
          :aria-invalid="!!error"
        />
        <p v-if="error" class="t-micro text-danger" role="alert">{{ error }}</p>
        <p v-if="hint" class="text-xs text-subtle">{{ hint }}</p>
      </div>
      <div v-if="mode === 'preview'" class="min-h-[30rem] grow">
        <div
          v-if="model.trim()"
          class="post-prose mx-auto max-w-[70ch]"
          v-html="preview"
          @click="onPreviewClick"
        />
        <p v-else class="text-muted">Nothing to preview yet.</p>
      </div>
    </div>

    <p class="t-micro border-t-2 border-line bg-raised px-5 py-2.5 text-muted">
      {{ stats.words }} words · {{ stats.characters }} characters · {{ stats.minutes }} min read
    </p>
  </section>
</template>
