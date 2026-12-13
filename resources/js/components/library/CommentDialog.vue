<script setup>
// The box for writing a comment or a reply. While only the owner can sign in, the name is
// their profile name and cannot be changed. It stays open, with the text, if saving fails.
import { computed, ref, watch } from 'vue'

import BaseButton from '@/components/ui/BaseButton.vue'
import BaseDialog from '@/components/ui/BaseDialog.vue'
import BaseField from '@/components/ui/BaseField.vue'
import { useProfileStore } from '@/stores/profile'

const MAX_BODY = 500

const open = defineModel('open', { type: Boolean, default: false })
const props = defineProps({
  // The name of the person replied to; '' for a new comment.
  replyTo: { type: String, default: '' },
  // Saves the text: resolves to { ok } or { ok: false, error }.
  send: { type: Function, required: true },
})

const profile = useProfileStore()
const name = computed(() => profile.profile?.name || 'You')
const body = ref('')
const attempted = ref(false)
const refused = ref('')
const sending = ref(false)

watch(open, (isOpen) => {
  if (!isOpen) return
  body.value = ''
  attempted.value = false
  refused.value = ''
})
watch(body, () => (refused.value = ''))

const error = computed(() => {
  if (refused.value) return refused.value
  return attempted.value && !body.value.trim() ? 'Write a comment first.' : ''
})

async function post() {
  if (sending.value) return
  attempted.value = true
  if (!body.value.trim()) return
  sending.value = true
  const result = await props.send(body.value.trim())
  sending.value = false
  if (result.ok) open.value = false
  else refused.value = result.error
}
</script>

<template>
  <BaseDialog v-model:open="open" icon="chat" :title="replyTo ? `Reply to ${replyTo}` : 'Add a comment'">
    <form class="flex flex-col gap-4" novalidate @submit.prevent="post">
      <BaseField :model-value="name" label="Name" readonly />
      <BaseField
        v-model="body"
        label="Comment"
        as="textarea"
        rows="4"
        required
        counter
        :maxlength="MAX_BODY"
        :error="error"
      />
      <div class="flex justify-end gap-3">
        <BaseButton size="sm" @click="open = false">Cancel</BaseButton>
        <BaseButton variant="primary" size="sm" type="submit" :loading="sending">Post</BaseButton>
      </div>
    </form>
  </BaseDialog>
</template>
