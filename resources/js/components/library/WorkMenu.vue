<script setup>
// The three-dot menu of a work.
import {
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuPortal,
  DropdownMenuRoot,
  DropdownMenuSeparator,
  DropdownMenuTrigger,
} from 'reka-ui'
import { RouterLink } from 'vue-router'

import BaseIcon from '@/components/ui/BaseIcon.vue'

defineProps({ work: { type: Object, required: true }, featured: Boolean })
const emit = defineEmits(['feature', 'delete'])

const item =
  'flex min-h-10 w-full cursor-pointer items-center gap-2.5 px-3 t-label text-muted outline-none data-[highlighted]:bg-raised data-[highlighted]:text-ink'
</script>

<template>
  <DropdownMenuRoot :modal="false">
    <DropdownMenuTrigger
      class="flex size-8 shrink-0 items-center justify-center text-muted hover:bg-raised hover:text-ink"
      :aria-label="`Actions for ${work.title}`"
    >
      <BaseIcon name="more_vert" :size="18" />
    </DropdownMenuTrigger>
    <DropdownMenuPortal>
      <DropdownMenuContent
        align="end"
        :side-offset="4"
        class="z-[1050] w-52 border-2 border-line bg-surface shadow-modal"
      >
        <DropdownMenuItem as-child>
          <RouterLink :to="{ name: 'work', params: { id: work.id } }" :class="item">
            <BaseIcon name="visibility" :size="18" /> View
          </RouterLink>
        </DropdownMenuItem>
        <DropdownMenuItem as-child>
          <RouterLink :to="{ name: 'work-edit', params: { id: work.id } }" :class="item">
            <BaseIcon name="edit" :size="18" /> Edit
          </RouterLink>
        </DropdownMenuItem>
        <DropdownMenuItem :class="item" @select="emit('feature')">
          <BaseIcon name="star" :size="18" />
          {{ featured ? 'Unfeature' : 'Add to featured' }}
        </DropdownMenuItem>
        <DropdownMenuSeparator class="h-0.5 bg-line" />
        <DropdownMenuItem :class="[item, 'text-danger!']" @select="emit('delete')">
          <BaseIcon name="delete" :size="18" /> Delete
        </DropdownMenuItem>
      </DropdownMenuContent>
    </DropdownMenuPortal>
  </DropdownMenuRoot>
</template>
