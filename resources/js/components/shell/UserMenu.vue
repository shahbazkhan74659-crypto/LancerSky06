<script setup>
import {
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuPortal,
  DropdownMenuRoot,
  DropdownMenuSeparator,
  DropdownMenuTrigger,
} from 'reka-ui'
import { ref } from 'vue'

import BaseIcon from '@/components/ui/BaseIcon.vue'
import PageLink from '@/components/ui/PageLink.vue'
import { useToast } from '@/composables/useToast'
import { errorText, useAuthStore } from '@/stores/auth'
import { useProfileStore } from '@/stores/profile'

import { ACCOUNT_ITEMS } from './nav'
import UserAvatar from './UserAvatar.vue'

const auth = useAuthStore()
const store = useProfileStore()
const toast = useToast()
const leaving = ref(false)

// On success App.vue sees the session end and returns to /login.
async function logOut() {
  if (leaving.value) return
  leaving.value = true
  const result = await auth.signOut()
  leaving.value = false
  if (!result.ok) toast.error(errorText(result.error))
}

const item =
  'flex w-full min-h-10 cursor-pointer items-center gap-2.5 px-3 t-label text-muted outline-none data-[highlighted]:bg-raised data-[highlighted]:text-ink'
</script>

<template>
  <DropdownMenuRoot :modal="false">
    <DropdownMenuTrigger
      class="flex h-full items-center gap-2.5 px-3 hover:bg-raised"
      aria-label="Account menu"
    >
      <UserAvatar />
      <span class="hidden max-w-44 flex-col text-left min-[1360px]:flex">
        <span class="t-label truncate">{{ store.profile?.name || '-' }}</span>
        <span class="t-micro truncate text-link">{{ store.profile?.city || '-' }} · DNH</span>
      </span>
      <BaseIcon name="keyboard_arrow_down" :size="18" class="hidden sm:inline-flex" />
    </DropdownMenuTrigger>
    <DropdownMenuPortal>
      <DropdownMenuContent
        align="end"
        :side-offset="6"
        class="z-[1050] w-64 border-2 border-line bg-surface shadow-modal"
      >
        <div class="border-b-2 border-line bg-raised px-3 py-2.5">
          <p class="t-label">{{ store.profile?.name || '-' }}</p>
          <p class="truncate text-xs text-muted">{{ auth.user?.email }}</p>
        </div>
        <DropdownMenuItem v-for="entry in ACCOUNT_ITEMS" :key="entry.label" as-child>
          <PageLink :to="entry.to" :class="item">
            <BaseIcon :name="entry.icon" :size="18" /> {{ entry.label }}
          </PageLink>
        </DropdownMenuItem>
        <DropdownMenuSeparator class="h-0.5 bg-line" />
        <DropdownMenuItem :class="[item, 'text-danger!']" @select="logOut">
          <BaseIcon name="logout" :size="18" /> Log out
        </DropdownMenuItem>
      </DropdownMenuContent>
    </DropdownMenuPortal>
  </DropdownMenuRoot>
</template>
