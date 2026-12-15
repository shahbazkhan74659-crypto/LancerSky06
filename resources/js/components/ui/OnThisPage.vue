<script setup>
// "On this page": the H2 headings of an article, marking the section being read. Used beside a
// blog post and a project's explanation.
import { onBeforeUnmount, onMounted, ref, watch } from 'vue'

const props = defineProps({
  // [{ id, text }] from renderMarkdown.
  headings: { type: Array, required: true },
  // The element the article is rendered in.
  article: { type: Object, default: null },
})

const current = ref('')

function mark() {
  const found = [...(props.article?.querySelectorAll('h2[id]') ?? [])]
  // The last heading above the upper third of the window; at the very bottom, the last one.
  const passed = found.filter((item) => item.getBoundingClientRect().top < window.innerHeight / 3)
  const atEnd = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 2
  const here = atEnd && window.scrollY > 0 ? found.at(-1) : (passed.at(-1) ?? found[0])
  current.value = here?.id ?? ''
}

const jump = (id) => props.article?.querySelector(`#${id}`)?.scrollIntoView()

watch(() => [props.article, props.headings], mark, { flush: 'post' })
onMounted(() => {
  mark()
  window.addEventListener('scroll', mark, { passive: true })
})
onBeforeUnmount(() => window.removeEventListener('scroll', mark))
</script>

<template>
  <nav v-if="headings.length" aria-label="On this page">
    <h2 class="t-label text-muted">On this page</h2>
    <ul class="mt-3 flex flex-col gap-2.5">
      <li v-for="heading in headings" :key="heading.id">
        <button
          type="button"
          class="block w-full border-l-4 pl-3 text-left text-sm hover:text-ink"
          :class="current === heading.id ? 'border-accent font-bold' : 'border-transparent text-muted'"
          :aria-current="current === heading.id ? 'location' : undefined"
          @click="jump(heading.id)"
        >
          {{ heading.text }}
        </button>
      </li>
    </ul>
  </nav>
</template>
