<script setup>
// The comments of a Library work or a blog post: a plain "Comments" heading with the list under
// it. Comment and Reply open a dialog. Frontend only: see stores/comments.js.
import { computed, ref, watch } from 'vue'

import CommentDialog from '@/components/library/CommentDialog.vue'
import { useCommentsStore } from '@/stores/comments'
import { useProfileStore } from '@/stores/profile'
import { addDays, relativeDay, toISODate } from '@/utils/dates'
import { initials } from '@/utils/format'

const props = defineProps({
  // Which post or work, e.g. 'post-3'.
  thread: { type: String, required: true },
  // What the thread starts with.
  samples: { type: Array, default: () => [] },
})

const store = useCommentsStore()
const profile = useProfileStore()
watch(
  () => props.thread,
  (thread) => store.start(thread, props.samples),
  { immediate: true },
)

const comments = computed(() => store.threads[props.thread] ?? [])
const count = computed(() =>
  comments.value.reduce((sum, comment) => sum + 1 + comment.replies.length, 0),
)
const nameOf = (item) => item.name || profile.profile?.name || 'You'
const commentDay = (daysAgo) => relativeDay(addDays(toISODate(), -daysAgo))

const writing = ref(false)
const replying = ref(null) // { parent, name } while replying

function compose() {
  replying.value = null
  writing.value = true
}

// A reply to a reply joins the same comment: there is one level of replies.
function reply(parent, item) {
  replying.value = { parent, name: nameOf(item) }
  writing.value = true
}

const post = (entry) => store.add(props.thread, entry, replying.value?.parent)

defineExpose({ compose })
</script>

<template>
  <section aria-labelledby="comments">
    <h2 id="comments" class="t-label text-muted">Comments ({{ count }})</h2>
    <p v-if="!comments.length" class="mt-3 text-sm text-muted">No comments yet.</p>
    <ul v-else class="mt-3 flex flex-col gap-4">
      <li v-for="comment in comments" :key="comment.id" class="flex flex-col gap-3">
        <div
          v-for="(item, index) in [comment, ...comment.replies]"
          :key="item.id"
          class="flex items-start gap-3"
          :class="index > 0 && 'ml-4 border-l-2 border-rule pl-3'"
        >
          <!-- Initials: blue for the owner, grey for everyone else. -->
          <span
            class="t-micro flex size-8 shrink-0 items-center justify-center border-2 border-line"
            :class="item.mine ? 'bg-primary text-on-primary' : 'bg-raised'"
            aria-hidden="true"
            >{{ initials(nameOf(item)) }}</span
          >
          <div class="min-w-0 flex-1">
            <p class="flex flex-wrap items-baseline gap-x-2">
              <span class="text-sm font-bold break-all">{{ nameOf(item) }}</span>
              <span class="text-xs text-subtle">{{ commentDay(item.daysAgo) }}</span>
            </p>
            <p class="text-sm break-words whitespace-pre-line text-muted">{{ item.body }}</p>
            <button
              type="button"
              class="t-micro mt-1 text-primary hover:underline"
              :aria-label="`Reply to ${nameOf(item)}`"
              @click="reply(comment, item)"
            >
              Reply
            </button>
          </div>
        </div>
      </li>
    </ul>

    <CommentDialog v-model:open="writing" :reply-to="replying?.name ?? ''" @post="post" />
  </section>
</template>
