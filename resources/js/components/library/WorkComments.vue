<script setup>
// The comments of a Library work or a blog post: a plain "Comments" heading with the list under
// it. Comment and Reply open a dialog. Read and saved through stores/comments.js.
import { computed, ref, watch } from 'vue'

import CommentDialog from '@/components/library/CommentDialog.vue'
import ConfirmDialog from '@/components/ui/ConfirmDialog.vue'
import { useToast } from '@/composables/useToast'
import { useCommentsStore } from '@/stores/comments'
import { useProfileStore } from '@/stores/profile'
import { relativeDay } from '@/utils/dates'
import { initials } from '@/utils/format'

// Which post or work, e.g. 'post-3'.
const props = defineProps({ thread: { type: String, required: true } })

const store = useCommentsStore()
const profile = useProfileStore()
const toast = useToast()
watch(
  () => props.thread,
  (thread) => store.load(thread),
  { immediate: true },
)

const current = computed(() => store.threads[props.thread])
const comments = computed(() => current.value?.comments ?? [])
const count = computed(() =>
  comments.value.reduce((sum, comment) => sum + 1 + (comment.replies?.length ?? 0), 0),
)
const nameOf = (item) => (item.mine ? profile.profile?.name || 'You' : item.name || 'Visitor')

const writing = ref(false)
const replying = ref(null) // { parentId, name } while replying

function compose() {
  replying.value = null
  writing.value = true
}

// A reply to a reply joins the same comment: there is one level of replies.
function reply(parent, item) {
  replying.value = { parentId: parent.id, name: nameOf(item) }
  writing.value = true
}

const send = (body) => store.add(props.thread, body, replying.value?.parentId ?? null)

const doomed = ref(null) // { id, hasReplies }
const deleting = ref(false)
async function confirmDelete() {
  if (deleting.value) return
  deleting.value = true
  const result = await store.remove(props.thread, doomed.value.id)
  deleting.value = false
  if (!result.ok) return toast.error(result.error)
  doomed.value = null
  toast.success('Comment deleted')
}

defineExpose({ compose })
</script>

<template>
  <section aria-labelledby="comments">
    <h2 id="comments" class="t-label text-muted">Comments ({{ count }})</h2>

    <div v-if="current?.status === 'error' && !comments.length" class="mt-3 text-sm text-muted">
      <p>Comments could not be loaded.</p>
      <button type="button" class="text-link underline" @click="store.load(thread)">Try again</button>
    </div>
    <p
      v-else-if="!comments.length && current?.status !== 'ready'"
      class="mt-3 text-sm text-muted"
      role="status"
    >
      Loading…
    </p>
    <p v-else-if="!comments.length" class="mt-3 text-sm text-muted">No comments yet.</p>

    <ul v-else class="mt-3 flex flex-col gap-4">
      <li v-for="comment in comments" :key="comment.id" class="flex flex-col gap-3">
        <div
          v-for="(item, index) in [comment, ...(comment.replies ?? [])]"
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
              <span class="text-xs text-subtle">{{ relativeDay(item.date) }}</span>
            </p>
            <p class="text-sm break-words whitespace-pre-line text-muted">{{ item.body }}</p>
            <div class="mt-1 flex gap-4">
              <button
                type="button"
                class="t-micro text-primary hover:underline"
                :aria-label="`Reply to ${nameOf(item)}`"
                @click="reply(comment, item)"
              >
                Reply
              </button>
              <button
                type="button"
                class="t-micro text-danger hover:underline"
                :aria-label="`Delete the comment by ${nameOf(item)}`"
                @click="doomed = { id: item.id, hasReplies: index === 0 && !!comment.replies?.length }"
              >
                Delete
              </button>
            </div>
          </div>
        </div>
      </li>
    </ul>

    <CommentDialog v-model:open="writing" :reply-to="replying?.name ?? ''" :send="send" />
    <ConfirmDialog
      :open="!!doomed"
      title="Delete this comment?"
      :message="
        doomed?.hasReplies
          ? 'Its replies are deleted with it. This cannot be undone.'
          : 'This cannot be undone.'
      "
      :busy="deleting"
      @confirm="confirmDelete"
      @cancel="doomed = null"
    />
  </section>
</template>
