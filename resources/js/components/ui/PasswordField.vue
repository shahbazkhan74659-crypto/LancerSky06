<script setup>
import { ref } from 'vue'

import BaseField from './BaseField.vue'

const model = defineModel({ type: String, default: '' })
const visible = ref(false)
</script>

<template>
  <BaseField v-model="model" :type="visible ? 'text' : 'password'" spellcheck="false">
    <template #trailing>
      <button
        type="button"
        class="t-micro px-2 py-2 text-link hover:underline"
        :aria-pressed="visible"
        @click="visible = !visible"
      >
        {{ visible ? 'Hide' : 'Show' }}<span class="sr-only"> password</span>
      </button>
    </template>
  </BaseField>
</template>
