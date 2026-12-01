<script setup>
import PageLink from '@/components/ui/PageLink.vue'

import BrandMark from './BrandMark.vue'
import { NAV_ITEMS } from './nav'

// These pages are not built yet; give an entry a `to` when its page exists.
const legal = [
  { label: 'Terms of Service' },
  { label: 'Privacy Policy' },
  { label: 'Data & backup' },
]
const plan = [
  'Private use for one year',
  'Clients and freelance work',
  'Projects and blogs to publish',
  'Personal leads on a map',
]
const year = new Date().getFullYear()
const link = 'inline-block py-1 text-sm text-muted hover:text-link hover:underline'
</script>

<template>
  <footer class="mt-auto border-t-2 border-line bg-well">
    <div class="shell grid gap-x-8 gap-y-10 py-10 sm:grid-cols-2 lg:grid-cols-4">
      <div class="flex flex-col items-start gap-4">
        <BrandMark />
        <p class="max-w-xs text-sm text-muted">
          Find, save, track and contact potential clients. Built for Indian freelancers, free to
          use.
        </p>
        <div class="flex flex-col items-start gap-2">
          <span class="t-micro border border-line bg-raised px-2 py-1">Free to use</span>
          <span class="t-micro border border-line bg-raised px-2 py-1 text-accent-ink">
            Starting in Dadra &amp; Nagar Haveli
          </span>
        </div>
      </div>

      <nav aria-label="Explore">
        <h2 class="t-label mb-3 border-b-2 border-line pb-2 text-sm!">Explore</h2>
        <ul>
          <li v-for="item in NAV_ITEMS" :key="item.id">
            <PageLink :to="item.to" :class="link">{{ item.label }}</PageLink>
          </li>
        </ul>
      </nav>

      <nav aria-label="Trust and safety">
        <h2 class="t-label mb-3 border-b-2 border-line pb-2 text-sm!">Trust &amp; Safety</h2>
        <ul>
          <li v-for="item in legal" :key="item.label">
            <PageLink :to="item.to" :class="link">{{ item.label }}</PageLink>
          </li>
        </ul>
      </nav>

      <div>
        <h2 class="t-label mb-3 border-b-2 border-line pb-2 text-sm!">This Year’s Plan</h2>
        <ol class="flex flex-col gap-2">
          <li v-for="(item, index) in plan" :key="item" class="flex gap-2 text-sm text-muted">
            <span class="t-data font-bold text-link">[0{{ index + 1 }}]</span>
            {{ item }}
          </li>
        </ol>
      </div>
    </div>
    <div class="border-t-2 border-line">
      <div class="shell flex flex-wrap justify-between gap-2 py-4">
        <p class="t-micro text-subtle">© {{ year }} LancerSky. All rights reserved.</p>
        <p class="t-micro text-subtle">We keep business contact information only. Made in India.</p>
      </div>
    </div>
  </footer>
</template>
