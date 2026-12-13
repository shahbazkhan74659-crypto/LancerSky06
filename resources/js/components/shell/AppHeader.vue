<script setup>
import {
  DialogClose,
  DialogContent,
  DialogOverlay,
  DialogPortal,
  DialogRoot,
  DialogTitle,
  DialogTrigger,
} from 'reka-ui'
import { computed, ref, watch } from 'vue'
import { RouterLink, useRoute } from 'vue-router'

import BaseIcon from '@/components/ui/BaseIcon.vue'
import PageLink from '@/components/ui/PageLink.vue'
import { useTheme } from '@/composables/useTheme'
import { sampleUnreadNotifications as unread } from '@/data/sample'

import BrandMark from './BrandMark.vue'
import { ACCOUNT_ITEMS, NAV_ITEMS } from './nav'
import ThemeToggle from './ThemeToggle.vue'
import UserMenu from './UserMenu.vue'

const route = useRoute()
const open = ref(false)
const active = computed(() => route.meta.nav)
const { theme } = useTheme()
const nextTheme = computed(() => (theme.value === 'dark' ? 'light' : 'dark'))

const iconButton =
  'relative flex size-9 shrink-0 items-center justify-center text-muted hover:bg-raised hover:text-ink'

watch(
  () => route.fullPath,
  () => (open.value = false),
)
</script>

<template>
  <header class="fixed inset-x-0 top-0 z-[1000] h-13 border-b border-rule bg-surface">
    <div class="shell flex h-full items-center justify-between gap-3">
      <div class="flex h-full min-w-0 items-center gap-3 xl:gap-8">
        <DialogRoot v-model:open="open">
          <DialogTrigger :class="[iconButton, '-ml-2 xl:hidden']" aria-label="Open menu">
            <BaseIcon name="menu" :size="22" />
          </DialogTrigger>
          <DialogPortal>
            <DialogOverlay class="fixed inset-0 z-[1100] bg-scrim" />
            <DialogContent
              class="fixed inset-y-0 left-0 z-[1101] flex w-72 max-w-[85vw] flex-col overflow-y-auto border-r border-rule bg-surface"
              :aria-describedby="undefined"
            >
              <div class="flex h-13 shrink-0 items-center justify-between border-b border-rule px-4">
                <DialogTitle as="div">
                  <BrandMark plain /><span class="sr-only"> menu</span>
                </DialogTitle>
                <DialogClose :class="[iconButton, '-mr-2']" aria-label="Close menu">
                  <BaseIcon name="close" />
                </DialogClose>
              </div>
              <nav class="py-2" aria-label="Mobile">
                <PageLink
                  v-for="item in NAV_ITEMS"
                  :key="item.id"
                  :to="item.to"
                  class="t-label flex min-h-11 w-full items-center gap-3 border-l-2 px-4"
                  :class="
                    active === item.id
                      ? 'border-primary bg-raised text-ink'
                      : 'border-transparent text-muted hover:bg-raised hover:text-ink'
                  "
                  :aria-current="active === item.id ? 'page' : undefined"
                  @click="item.to && (open = false)"
                >
                  <BaseIcon :name="item.icon" :size="18" /> {{ item.label }}
                </PageLink>
              </nav>
              <div class="flex items-center justify-between border-y border-rule px-4 py-3">
                <span class="t-label">Theme</span>
                <ThemeToggle />
              </div>
              <p class="t-micro px-4 pt-5 pb-2 text-subtle">Account</p>
              <nav aria-label="Account">
                <PageLink
                  v-for="item in ACCOUNT_ITEMS"
                  :key="item.label"
                  :to="item.to"
                  class="t-label flex min-h-11 w-full items-center gap-3 px-4 text-muted hover:bg-raised hover:text-ink"
                  @click="item.to && (open = false)"
                >
                  <BaseIcon :name="item.icon" :size="18" /> {{ item.label }}
                </PageLink>
              </nav>
            </DialogContent>
          </DialogPortal>
        </DialogRoot>

        <RouterLink :to="{ name: 'home' }" class="flex items-center" aria-label="LancerSky home">
          <BrandMark plain />
        </RouterLink>

        <nav class="hidden h-full items-stretch gap-1 xl:flex" aria-label="Primary">
          <PageLink
            v-for="item in NAV_ITEMS"
            :key="item.id"
            :to="item.to"
            class="t-label relative flex items-center px-3 after:absolute after:inset-x-3 after:bottom-0 after:h-0.5"
            :class="
              active === item.id ? 'text-ink after:bg-primary' : 'text-muted hover:text-ink'
            "
            :aria-current="active === item.id ? 'page' : undefined"
          >
            {{ item.label }}
          </PageLink>
        </nav>
      </div>

      <div class="flex items-center gap-1">
        <button
          type="button"
          :class="[iconButton, 'max-sm:hidden']"
          :aria-label="`Switch to ${nextTheme} theme`"
          :title="`Switch to ${nextTheme} theme`"
          @click="theme = nextTheme"
        >
          <BaseIcon :name="`${nextTheme}_mode`" :size="20" />
        </button>
        <PageLink :class="iconButton" :aria-label="`Notifications, ${unread} unread`">
          <BaseIcon name="notifications" :size="20" />
          <span
            v-if="unread"
            class="absolute top-1 right-1 flex h-3.5 min-w-3.5 items-center justify-center bg-accent px-0.5 font-display text-[9px] leading-none font-bold text-on-accent"
            aria-hidden="true"
            >{{ unread }}</span
          >
        </PageLink>
        <div class="ml-2">
          <UserMenu />
        </div>
      </div>
    </div>
  </header>
</template>
