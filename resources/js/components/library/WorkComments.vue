<script setup>
// The comments of a work: a box for the owner, then the newest first, each with one level of
// replies. Frontend only: see stores/library.js.
import { computed, ref } from 'vue'

import UserAvatar from '@/components/shell/UserAvatar.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import SectionHead from '@/components/ui/SectionHead.vue'
import { useLibraryStore } from '@/stores/library'
import { useProfileStore } from '@/stores/profile'
import { relativeDay } from '@/utils/dates'
import { initials } from '@/utils/format'

const MAX = 500
const PAGE = 3

const props = defineProps({ work: { type: Object, required: true } })

const store = useLibraryStore()
const profile = useProfileStore()

const text = ref('')
const reply = ref('')
const replyingTo = ref(null) // the id of the comment whose reply box is open
const shown = ref(PAGE)
const box = ref(null)

const total = computed(() =>
  props.work.comments.reduce((sum, entry) => sum + 1 + entry.replies.length, 0),
)
const nameOf = (entry) => (entry.mine ? profile.profile?.name || 'You' : entry.name)

function post() {
  if (!text.value.trim()) return
  store.addComment(props.work, text.value.trim())
  text.value = ''
}

function openReply(parent) {
  replyingTo.value = parent.id
  reply.value = ''
}

function postReply(parent) {
  if (!reply.value.trim()) return
  store.addComment(props.work, reply.value.trim(), parent)
  replyingTo.value = null
}

defineExpose({
  total,
  focus() {
    box.value.scrollIntoView({ block: 'center' })
    box.value.focus({ preventScroll: true })
  },
})

const action = 't-micro text-subtle hover:text-link aria-pressed:text-link'
</script>

<template>
  <section class="card" aria-labelledby="comments">
    <SectionHead id="comments" :title="`Comments (${total})`" />

    <form class="flex items-start gap-4 border-b-2 border-line p-6" @submit.prevent="post">
      <UserAvatar :size="36" />
      <div class="flex min-w-0 flex-1 flex-col gap-2">
        <textarea
          ref="box"
          v-model="text"
          class="control block"
          rows="3"
          :maxlength="MAX"
          placeholder="Write a comment…"
          aria-label="Write a comment"
        />
        <div class="flex items-center justify-between gap-3">
          <span class="t-micro text-subtle">{{ text.length }} / {{ MAX }}</span>
          <BaseButton variant="primary" size="sm" type="submit" :disabled="!text.trim()"
            >Post comment</BaseButton
          >
        </div>
      </div>
    </form>

    <p v-if="!work.comments.length" class="p-6 text-muted">No comments yet.</p>

    <ul v-else class="divide-y divide-rule">
      <li v-for="entry in work.comments.slice(0, shown)" :key="entry.id" class="flex flex-col gap-4 p-6">
        <div
          v-for="(item, index) in [entry, ...entry.replies]"
          :key="item.id"
          class="flex items-start gap-4"
          :class="index > 0 && 'ml-12 border-l-2 border-rule pl-4'"
        >
          <UserAvatar v-if="item.mine" :size="36" />
          <span
            v-else
            class="t-label flex size-9 shrink-0 items-center justify-center border-2 border-line bg-raised"
            aria-hidden="true"
            >{{ initials(item.name) }}</span
          >
          <div class="flex min-w-0 flex-1 flex-col gap-1">
            <p class="flex flex-wrap items-baseline gap-2">
              <span class="t-h3 text-base!">{{ nameOf(item) }}</span>
              <span class="text-xs text-subtle">{{ relativeDay(item.date) }}</span>
            </p>
            <p class="break-words whitespace-pre-line text-muted">{{ item.text }}</p>
            <div class="flex gap-4 pt-1">
              <button
                type="button"
                :class="action"
                :aria-pressed="item.liked"
                @click="store.toggleLike(item)"
              >
                Like<template v-if="item.likes"> {{ item.likes }}</template>
              </button>
              <button type="button" :class="action" @click="openReply(entry)">Reply</button>
            </div>
          </div>
        </div>

        <form
          v-if="replyingTo === entry.id"
          class="ml-12 flex flex-col gap-2"
          @submit.prevent="postReply(entry)"
        >
          <textarea
            v-model="reply"
            class="control block"
            rows="2"
            :maxlength="MAX"
            :placeholder="`Reply to ${nameOf(entry)}…`"
            :aria-label="`Reply to ${nameOf(entry)}`"
          />
          <div class="flex justify-end gap-3">
            <BaseButton size="sm" @click="replyingTo = null">Cancel</BaseButton>
            <BaseButton variant="primary" size="sm" type="submit" :disabled="!reply.trim()"
              >Post reply</BaseButton
            >
          </div>
        </form>
      </li>
    </ul>

    <div v-if="work.comments.length > shown" class="flex justify-center border-t border-rule p-4">
      <button type="button" class="t-label text-link hover:underline" @click="shown += PAGE">
        Show more comments
      </button>
    </div>
  </section>
</template>
