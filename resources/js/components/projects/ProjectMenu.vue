<script setup>
// The three-dot menu of a project.
import {
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuLabel,
  DropdownMenuPortal,
  DropdownMenuRadioGroup,
  DropdownMenuRadioItem,
  DropdownMenuRoot,
  DropdownMenuSeparator,
  DropdownMenuTrigger,
} from 'reka-ui'
import { RouterLink } from 'vue-router'

import BaseIcon from '@/components/ui/BaseIcon.vue'
import { WEB_PROJECT_STATUSES } from '@/data/constants'

// `noEdit` leaves Edit out where the page has its own button for it.
defineProps({ project: { type: Object, required: true }, noEdit: Boolean })
const emit = defineEmits(['status', 'feature', 'delete'])

const item =
  'flex min-h-10 w-full cursor-pointer items-center gap-2.5 px-3 t-label text-muted outline-none data-[highlighted]:bg-raised data-[highlighted]:text-ink'
</script>

<template>
  <DropdownMenuRoot :modal="false">
    <DropdownMenuTrigger
      class="flex size-8 shrink-0 items-center justify-center border-2 border-line bg-raised text-muted hover:bg-highest hover:text-ink data-[state=open]:bg-highest data-[state=open]:text-ink"
      :aria-label="`Actions for ${project.title}`"
    >
      <BaseIcon name="more_vert" :size="18" />
    </DropdownMenuTrigger>
    <DropdownMenuPortal>
      <DropdownMenuContent
        align="end"
        :side-offset="4"
        class="z-[1050] w-56 border-2 border-line bg-surface shadow-modal"
      >
        <template v-if="!noEdit">
          <DropdownMenuItem as-child>
            <RouterLink :to="{ name: 'project-edit', params: { id: project.id } }" :class="item">
              <BaseIcon name="edit" :size="18" /> Edit
            </RouterLink>
          </DropdownMenuItem>
          <DropdownMenuSeparator class="h-0.5 bg-line" />
        </template>
        <DropdownMenuLabel class="t-micro block px-3 pt-2 pb-1 text-subtle"
          >Change status</DropdownMenuLabel
        >
        <DropdownMenuRadioGroup
          :model-value="project.status"
          @update:model-value="emit('status', $event)"
        >
          <DropdownMenuRadioItem
            v-for="(label, value) in WEB_PROJECT_STATUSES"
            :key="value"
            :value="value"
            :class="[item, 'justify-between']"
          >
            {{ label }}
            <BaseIcon
              v-if="project.status === value"
              name="check"
              :size="18"
              class="text-success"
            />
          </DropdownMenuRadioItem>
        </DropdownMenuRadioGroup>
        <DropdownMenuSeparator class="h-0.5 bg-line" />
        <DropdownMenuItem :class="item" @select="emit('feature')">
          <BaseIcon name="star" :size="18" />
          {{ project.featured ? 'Unfeature' : 'Make featured' }}
        </DropdownMenuItem>
        <DropdownMenuItem :class="[item, 'text-danger!']" @select="emit('delete')">
          <BaseIcon name="delete" :size="18" /> Delete
        </DropdownMenuItem>
      </DropdownMenuContent>
    </DropdownMenuPortal>
  </DropdownMenuRoot>
</template>
