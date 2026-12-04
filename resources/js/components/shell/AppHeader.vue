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
import { sampleUnreadNotifications as unread } from '@/data/sample'

import BrandMark from './BrandMark.vue'
import { ACCOUNT_ITEMS, NAV_ITEMS } from './nav'
import ThemeToggle from './ThemeToggle.vue'
import UserMenu from './UserMenu.vue'

const route = useRoute()
const open = ref(false)
const active = computed(() => route.meta.nav)

watch(
  () => route.fullPath,
  () => (open.value = false),
)
</script>

<template>
  <header class="fixed inset-x-0 top-0 z-[1000] h-13 border-b-2 border-line bg-surface">
    <div class="shell flex h-full items-stretch justify-between gap-2 px-0! md:pl-6!">
      <div class="flex min-w-0 items-stretch">
        <DialogRoot v-model:open="open">
          <DialogTrigger
            class="flex w-14 items-center justify-center border-r-2 border-line xl:hidden"
            aria-label="Open menu"
          >
            <BaseIcon name="menu" :size="24" />
          </DialogTrigger>
          <DialogPortal>
            <DialogOverlay class="fixed inset-0 z-[1100] bg-scrim" />
            <DialogContent
              class="fixed inset-y-0 left-0 z-[1101] flex w-72 max-w-[85vw] flex-col overflow-y-auto border-r-2 border-line bg-surface"
              :aria-describedby="undefined"
            >
              <div
                class="flex h-13 shrink-0 items-center justify-between border-b-2 border-line px-4"
              >
                <DialogTitle as="div"><BrandMark /><span class="sr-only"> menu</span></DialogTitle>
                <DialogClose
                  class="flex size-9 items-center justify-center"
                  aria-label="Close menu"
                >
                  <BaseIcon name="close" />
                </DialogClose>
              </div>
              <nav aria-label="Mobile">
                <PageLink
                  v-for="item in NAV_ITEMS"
                  :key="item.id"
                  :to="item.to"
                  class="t-label flex min-h-12 w-full items-center gap-3 border-b-2 border-line px-4"
                  :class="active === item.id ? 'bg-primary text-on-primary' : 'text-muted'"
                  :aria-current="active === item.id ? 'page' : undefined"
                  @click="item.to && (open = false)"
                >
                  <BaseIcon :name="item.icon" /> {{ item.label }}
                </PageLink>
              </nav>
              <div class="flex items-center justify-between border-b-2 border-line px-4 py-3">
                <span class="t-label">Theme</span>
                <ThemeToggle />
              </div>
              <p class="t-micro px-4 pt-5 pb-2 text-subtle">Account</p>
              <nav aria-label="Account">
                <PageLink
                  v-for="item in ACCOUNT_ITEMS"
                  :key="item.label"
                  :to="item.to"
                  class="t-label flex min-h-11 w-full items-center gap-3 px-4 text-muted"
                  @click="item.to && (open = false)"
                >
                  <BaseIcon :name="item.icon" :size="18" /> {{ item.label }}
                </PageLink>
              </nav>
            </DialogContent>
          </DialogPortal>
        </DialogRoot>

        <RouterLink
          :to="{ name: 'home' }"
          class="flex items-center border-line px-3 xl:border-r-2 xl:pr-6 xl:pl-0"
          aria-label="LancerSky home"
        >
          <BrandMark />
        </RouterLink>

        <nav class="hidden items-stretch xl:flex" aria-label="Primary">
          <PageLink
            v-for="item in NAV_ITEMS"
            :key="item.id"
            :to="item.to"
            class="t-label flex w-24 items-center justify-center border-r-2 border-line"
            :class="
              active === item.id
                ? 'bg-primary text-on-primary'
                : 'text-muted hover:bg-raised hover:text-ink'
            "
            :aria-current="active === item.id ? 'page' : undefined"
          >
            {{ item.label }}
          </PageLink>
        </nav>
      </div>

      <div class="flex items-stretch">
        <PageLink
          class="relative flex w-12 items-center justify-center border-l-2 border-line text-muted hover:bg-raised hover:text-ink sm:w-14"
          :aria-label="`Notifications, ${unread} unread`"
        >
          <BaseIcon name="notifications" />
          <span
            v-if="unread"
            class="absolute top-2.5 right-1.5 flex h-4 min-w-4 items-center justify-center bg-accent px-0.5 font-display text-[10px] font-bold text-on-accent"
            aria-hidden="true"
            >{{ unread }}</span
          >
        </PageLink>
        <div class="hidden items-center border-l-2 border-line px-3 sm:flex">
          <ThemeToggle />
        </div>
        <div class="flex items-stretch border-l-2 border-line xl:border-r-0">
          <UserMenu />
        </div>
      </div>
    </div>
  </header>
</template>
