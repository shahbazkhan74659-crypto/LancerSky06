<script setup>
// The box for writing a comment or a reply: a name and the text, both required. A name other
// than the signed-in user's is remembered in this browser for next time.
import { computed, ref, watch } from 'vue'

import BaseButton from '@/components/ui/BaseButton.vue'
import BaseDialog from '@/components/ui/BaseDialog.vue'
import BaseField from '@/components/ui/BaseField.vue'
import { useProfileStore } from '@/stores/profile'

const MAX_NAME = 50
const MAX_BODY = 500
const REMEMBERED = 'lancersky:comment-name'

const open = defineModel('open', { type: Boolean, default: false })
// The name of the person replied to; '' for a new comment.
const props = defineProps({ replyTo: { type: String, default: '' } })
const emit = defineEmits(['post'])

const profile = useProfileStore()
const ownName = computed(() => profile.profile?.name ?? '')
const name = ref('')
const body = ref('')
const attempted = ref(false)

// Storage can be switched off in a browser; the name is then simply not remembered.
function remembered() {
  try {
    return localStorage.getItem(REMEMBERED) ?? ''
  } catch {
    return ''
  }
}
function remember(value) {
  try {
    if (value === ownName.value) localStorage.removeItem(REMEMBERED)
    else localStorage.setItem(REMEMBERED, value)
  } catch {
    // not remembered
  }
}

watch(open, (isOpen) => {
  if (!isOpen) return
  name.value = remembered() || ownName.value
  body.value = ''
  attempted.value = false
})

const errors = computed(() =>
  attempted.value
    ? {
        name: name.value.trim() ? '' : 'Enter your name.',
        body: body.value.trim() ? '' : 'Write a comment first.',
      }
    : { name: '', body: '' },
)

function post() {
  attempted.value = true
  if (errors.value.name || errors.value.body) return
  const author = name.value.trim()
  remember(author)
  emit('post', { name: author, body: body.value.trim(), mine: author.toLowerCase() === ownName.value.trim().toLowerCase() })
  open.value = false
}
</script>

<template>
  <BaseDialog v-model:open="open" icon="chat" :title="replyTo ? `Reply to ${replyTo}` : 'Add a comment'">
    <form class="flex flex-col gap-4" novalidate @submit.prevent="post">
      <BaseField
        v-model="name"
        label="Name"
        required
        :maxlength="MAX_NAME"
        :error="errors.name"
        autocomplete="name"
      />
      <BaseField
        v-model="body"
        label="Comment"
        as="textarea"
        rows="4"
        required
        counter
        :maxlength="MAX_BODY"
        :error="errors.body"
      />
      <div class="flex justify-end gap-3">
        <BaseButton size="sm" @click="open = false">Cancel</BaseButton>
        <BaseButton variant="primary" size="sm" type="submit">Post</BaseButton>
      </div>
    </form>
  </BaseDialog>
</template>
