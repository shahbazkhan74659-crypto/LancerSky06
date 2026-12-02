<script setup>
import { computed } from 'vue'

import BaseChip from '@/components/ui/BaseChip.vue'
import { stageById } from '@/data/constants'

const props = defineProps({ status: { type: String, required: true } })
const stage = computed(() => stageById(props.status))
</script>

<template>
  <BaseChip :tone="stage.tone" :solid="status === 'won'" dot class="whitespace-nowrap">
    {{ stage.label }}
  </BaseChip>
</template>
