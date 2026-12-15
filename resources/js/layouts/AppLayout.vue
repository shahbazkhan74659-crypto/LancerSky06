<script setup>
// The shell of every signed-in page: fixed header, the page in <main>, footer. The list of the
// section the owner is in is kept alive, so coming back to it from one of its records (Cancel,
// Save, a backlink) shows it exactly as it was left; leaving the section forgets it.
import { RouterView } from 'vue-router'

import AppFooter from '@/components/shell/AppFooter.vue'
import AppHeader from '@/components/shell/AppHeader.vue'
import { useLoginScale } from '@/composables/useLoginScale'
import { KEPT_LISTS } from '@/router/listMemory'

const scale = useLoginScale()

/** The names of the page components to keep: only the list of the current section. */
const kept = (route) => [KEPT_LISTS[route.meta.nav]].filter(Boolean)
</script>

<template>
  <div data-app-shell class="flex min-h-dvh flex-col">
    <a
      href="#content"
      class="t-label fixed top-2 left-2 z-[1400] -translate-y-24 border-2 border-line bg-accent px-4 py-2 text-on-accent focus:translate-y-0"
      >Skip to content</a
    >
    <AppHeader />
    <main id="content" tabindex="-1" class="flex-1 pt-13 outline-none">
      <!-- Same scale as the sign-in card, so both have equal-sized parts. -->
      <!-- --page-zoom lets a full-height page divide its viewport heights by the scale. -->
      <div :style="scale < 1 ? { zoom: scale, '--page-zoom': scale } : undefined">
        <RouterView v-slot="{ Component, route }">
          <!-- A new key per path resets screen state when moving between records. -->
          <KeepAlive :include="kept(route)">
            <component :is="Component" :key="route.path" />
          </KeepAlive>
        </RouterView>
      </div>
    </main>
    <AppFooter />
  </div>
</template>
