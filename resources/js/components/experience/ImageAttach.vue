<script setup>
// Pick one private image (JPG or PNG up to 2 MB). The value is a newly picked file, the stored
// picture ({ id, name, size, url }) or null. Nothing is sent until the form is saved.
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import FileDrop from '@/components/ui/FileDrop.vue'
import { IMAGE_TYPES } from '@/utils/files'
import { formatBytes } from '@/utils/format'

const file = defineModel({ type: Object, default: null })
defineProps({
  label: { type: String, required: true },
  // For a group of pickers that shares one note.
  hideNote: Boolean,
})
</script>

<template>
  <div class="flex flex-col gap-3">
    <FileDrop :label="label" hint="JPG or PNG up to 2 MB" :types="IMAGE_TYPES" @select="file = $event" />
    <div v-if="file" class="card flex flex-wrap items-center gap-3 p-3">
      <img v-if="file.url" :src="file.url" alt="" class="size-12 border-2 border-line object-cover" />
      <span v-else class="bg-plinth p-2 text-plinth-ink"><BaseIcon name="description" /></span>
      <p class="min-w-0 flex-1">
        <span class="t-label block break-all normal-case">{{ file.name }}</span
        ><span class="t-micro text-muted">{{ formatBytes(file.size) }}</span>
      </p>
      <BaseButton variant="danger" size="sm" @click="file = null">Remove</BaseButton>
    </div>
    <p v-if="!hideNote" class="flex gap-2 border-l-4 border-primary bg-well p-3 text-[13px] text-muted">
      <BaseIcon name="lock" :size="16" /> Private. Only you will see it.
    </p>
  </div>
</template>
