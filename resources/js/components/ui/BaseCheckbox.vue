<script setup>
import { CheckboxIndicator, CheckboxRoot } from 'reka-ui'
import { useId } from 'vue'

import BaseIcon from './BaseIcon.vue'

const model = defineModel({ type: Boolean, default: false })
defineProps({ label: { type: String, required: true } })
const id = useId()
</script>

<template>
  <div class="flex items-center gap-2">
    <CheckboxRoot
      :id="id"
      v-model="model"
      class="flex size-[18px] shrink-0 items-center justify-center border-2 border-line bg-well data-[state=checked]:bg-primary data-[state=checked]:text-on-primary"
    >
      <CheckboxIndicator class="flex"><BaseIcon name="check" :size="16" /></CheckboxIndicator>
    </CheckboxRoot>
    <label :for="id" class="t-micro cursor-pointer py-1 text-muted select-none">{{ label }}</label>
  </div>
</template>
