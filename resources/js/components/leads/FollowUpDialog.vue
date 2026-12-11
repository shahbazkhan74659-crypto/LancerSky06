<script setup>
// Sets the next follow-up date and memo of one lead.
import { computed, ref, watch } from 'vue'

import BaseButton from '@/components/ui/BaseButton.vue'
import BaseDialog from '@/components/ui/BaseDialog.vue'
import BaseField from '@/components/ui/BaseField.vue'
import { useToast } from '@/composables/useToast'
import { useLeadsStore } from '@/stores/leads'
import { toISODate } from '@/utils/dates'

const open = defineModel('open', { type: Boolean, default: false })
const props = defineProps({ leadId: { type: [String, Number], default: '' } })

const store = useLeadsStore()
const toast = useToast()
const today = toISODate()

const lead = computed(() => store.byId(props.leadId))
const date = ref('')
const note = ref('')
const error = ref('')

// Each opening starts from what the lead has now. A date already past is moved to today.
watch(open, (isOpen) => {
  if (!isOpen) return
  const current = lead.value?.followUp ?? today
  date.value = current < today ? today : current
  note.value = lead.value?.followUpNote ?? ''
  error.value = ''
})

const saving = ref(false)
async function submit() {
  if (saving.value) return
  if (!date.value) return (error.value = 'Choose a date.')
  if (date.value < today) return (error.value = 'Choose today or a later date.')

  saving.value = true
  const result = await store.scheduleFollowUp(props.leadId, date.value, note.value)
  saving.value = false
  if (!result.ok) {
    error.value = result.fieldErrors?.date ?? ''
    return toast.error(result.error)
  }
  open.value = false
  toast.success('Follow-up scheduled')
}
</script>

<template>
  <BaseDialog v-model:open="open" title="Schedule follow-up" icon="event">
    <form class="flex flex-col gap-4" novalidate @submit.prevent="submit">
      <p v-if="lead" class="t-h3">{{ lead.name }} <span class="text-muted">· {{ lead.city }}</span></p>
      <BaseField
        v-model="date"
        label="Follow-up date"
        type="date"
        :min="today"
        required
        :error="error"
      />
      <BaseField
        v-model="note"
        label="Memo / objective"
        as="textarea"
        rows="3"
        :maxlength="200"
        counter
        placeholder="What to bring, ask or confirm"
      />
      <div class="flex flex-wrap justify-end gap-3">
        <BaseButton variant="ghost" @click="open = false">Cancel</BaseButton>
        <BaseButton type="submit" variant="primary" icon="save" :loading="saving"
          >Save follow-up</BaseButton
        >
      </div>
    </form>
  </BaseDialog>
</template>
