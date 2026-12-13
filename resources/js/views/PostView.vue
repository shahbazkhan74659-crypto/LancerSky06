<script setup>
// Reading one post (/blog/<id>): the article with no card around it, and a sidebar that stays
// in view with its sections and the Markdown actions. The router has checked that the id exists.
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'
import { RouterLink } from 'vue-router'

import ShareMenu from '@/components/library/ShareMenu.vue'
import WorkComments from '@/components/library/WorkComments.vue'
import BackLink from '@/components/ui/BackLink.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseChip from '@/components/ui/BaseChip.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import { useClipboard } from '@/composables/useClipboard'
import { useToast } from '@/composables/useToast'
import { POST_SECTIONS } from '@/data/constants'
import { useCommentsStore } from '@/stores/comments'
import { usePostsStore } from '@/stores/posts'
import { formatDate, formatDateTime } from '@/utils/dates'
import { downloadText } from '@/utils/files'
import { codeToCopy, renderMarkdown, textStats } from '@/utils/markdown'

const props = defineProps({ id: { type: String, required: true } })

const store = usePostsStore()
const copy = useClipboard()

const post = computed(() => store.byId(props.id))
const content = computed(() => renderMarkdown(post.value?.body))
const minutes = computed(() => textStats(post.value?.body).minutes || post.value?.minutes || 1)

const comments = ref(null)

const feedback = useCommentsStore()
const toast = useToast()
const thread = computed(() => `post-${props.id}`)
const likes = computed(() => feedback.threads[thread.value])
async function like() {
  const result = await feedback.toggleLike(thread.value)
  if (!result.ok) toast.error(result.error)
}

// Neighbours by post date.
const position = computed(() => store.sorted.findIndex((item) => item === post.value))
const previous = computed(() => store.sorted[position.value + 1])
const next = computed(() => (position.value > 0 ? store.sorted[position.value - 1] : undefined))

const source = computed(() =>
  [`# ${post.value.title}`, post.value.subtitle, post.value.body].filter(Boolean).join('\n\n'),
)
const fileName = computed(
  () =>
    `${
      post.value.title
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-|-$/g, '') || 'post'
    }.md`,
)

function onArticleClick(event) {
  const code = codeToCopy(event)
  if (code !== null) copy(code, 'Code copied')
}

// ----- "On this page": marks the section being read -----

const article = ref(null)
const current = ref('')

function mark() {
  const headings = [...(article.value?.querySelectorAll('h2[id]') ?? [])]
  // The last heading above the upper third of the window; at the very bottom, the last one.
  const passed = headings.filter((item) => item.getBoundingClientRect().top < window.innerHeight / 3)
  const atEnd = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 2
  const found = atEnd && window.scrollY > 0 ? headings.at(-1) : (passed.at(-1) ?? headings[0])
  current.value = found?.id ?? ''
}

const jump = (id) => article.value.querySelector(`#${id}`)?.scrollIntoView()

onMounted(() => {
  mark()
  window.addEventListener('scroll', mark, { passive: true })
})
onBeforeUnmount(() => window.removeEventListener('scroll', mark))
</script>

<template>
  <div v-if="post" class="mx-auto w-full max-w-[75rem] px-4 py-6 md:px-6">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b-2 border-line pb-4">
      <span class="t-label"><BackLink :fallback="{ to: { name: 'blog' }, label: 'Blog' }" /></span>
      <BaseButton size="sm" icon="edit" :to="{ name: 'post-edit', params: { id } }"
        >Edit post</BaseButton
      >
    </div>

    <div class="mt-4 flex flex-wrap justify-end gap-x-6 gap-y-2">
      <button
        type="button"
        class="t-label flex items-center gap-2 hover:text-link"
        @click="copy(source, 'Markdown copied')"
      >
        <BaseIcon name="content_copy" :size="18" /> Copy Markdown
      </button>
      <button
        type="button"
        class="t-label flex items-center gap-2 hover:text-link"
        @click="downloadText(fileName, source, 'text/markdown')"
      >
        <BaseIcon name="download" :size="18" /> Download .md
      </button>
    </div>

    <header class="mt-6 max-w-[55rem]">
      <p class="flex flex-wrap items-center gap-3">
        <BaseChip v-if="post.status === 'draft'" tone="accent" solid>Draft</BaseChip>
        <span class="t-label text-link">{{ POST_SECTIONS[post.section] }}</span>
      </p>
      <h1 class="mt-3 font-display text-[clamp(2rem,1.4rem+2.2vw,3rem)] leading-tight font-bold">
        {{ post.title }}
      </h1>
      <p v-if="post.subtitle" class="mt-4 text-lg text-muted">{{ post.subtitle }}</p>
      <div class="mt-5 flex flex-wrap items-center gap-2 text-sm text-muted">
        <span>{{ formatDate(post.date) }}</span>
        <span aria-hidden="true">·</span>
        <span>{{ minutes }} min read</span>
        <template v-if="post.tags.length">
          <span aria-hidden="true">·</span>
          <BaseChip v-for="tag in post.tags" :key="tag">{{ tag }}</BaseChip>
        </template>
      </div>
    </header>

    <figure v-if="post.cover" class="mt-8">
      <img
        :src="post.cover"
        alt=""
        class="aspect-[16/7] w-full border-2 border-line object-cover shadow-card"
      />
      <figcaption v-if="post.metric" class="mt-4 text-sm text-muted">
        Result: {{ post.metric }}
      </figcaption>
    </figure>

    <div class="mt-12 flex items-start justify-between gap-12 max-lg:flex-col">
      <div class="w-full max-w-[70ch] min-w-0">
        <article ref="article" class="post-prose" v-html="content.html" @click="onArticleClick" />

        <div class="mt-10 border-t-2 border-line pt-5">
          <p class="text-sm text-muted">
            {{
              post.updatedAt
                ? `Last saved ${formatDateTime(post.updatedAt)}`
                : `Posted ${formatDate(post.date)}`
            }}
          </p>
          <nav
            v-if="previous || next"
            class="mt-8 grid grid-cols-2 border-t-2 border-line pt-5"
            aria-label="More posts"
          >
            <RouterLink
              v-if="previous"
              :to="{ name: 'post', params: { id: previous.id } }"
              class="group border-r-2 border-line pr-5"
            >
              <span class="t-label block text-muted">Previous post</span>
              <span class="t-h3 mt-1 block group-hover:text-link">{{ previous.title }}</span>
            </RouterLink>
            <span v-else class="border-r-2 border-line" />
            <RouterLink
              v-if="next"
              :to="{ name: 'post', params: { id: next.id } }"
              class="group pl-5 text-right"
            >
              <span class="t-label block text-muted">Next post</span>
              <span class="t-h3 mt-1 block group-hover:text-link">{{ next.title }}</span>
            </RouterLink>
          </nav>
        </div>
      </div>

      <aside
        class="scroll-area flex w-[22rem] max-w-full shrink-0 flex-col gap-5 pr-2 pb-2 *:shrink-0 lg:sticky lg:top-[calc(3.25rem/var(--page-zoom,1)+1.5rem)] lg:max-h-[calc((100dvh-3.25rem)/var(--page-zoom,1)-3rem)]"
      >
        <nav v-if="content.headings.length" aria-label="On this page">
          <h2 class="t-label text-muted">On this page</h2>
          <ul class="mt-3 flex flex-col gap-2.5">
            <li v-for="heading in content.headings" :key="heading.id">
              <button
                type="button"
                class="block w-full border-l-4 pl-3 text-left text-sm hover:text-ink"
                :class="
                  current === heading.id
                    ? 'border-accent font-bold'
                    : 'border-transparent text-muted'
                "
                :aria-current="current === heading.id ? 'location' : undefined"
                @click="jump(heading.id)"
              >
                {{ heading.text }}
              </button>
            </li>
          </ul>
        </nav>
        <hr v-if="content.headings.length" class="border-t-2 border-line" />
                <div class="grid grid-cols-3 gap-2">
          <BaseButton
            size="sm"
            icon="thumb_up"
            class="px-1!"
            :variant="likes?.liked ? 'primary' : 'neutral'"
            :aria-pressed="!!likes?.liked"
            @click="like"
            >Like {{ likes?.likes ?? 0 }}</BaseButton
          >
          <BaseButton size="sm" icon="chat" class="px-1!" @click="comments.compose()"
            >Comment</BaseButton
          >
          <ShareMenu :title="post.title">
            <BaseButton size="sm" icon="share" class="px-1!">Share</BaseButton>
          </ShareMenu>
        </div>
        <WorkComments ref="comments" :thread="`post-${post.id}`" />
      </aside>
    </div>
  </div>
</template>
