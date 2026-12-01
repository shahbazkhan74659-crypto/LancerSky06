<script setup>
import BaseIcon from '@/components/ui/BaseIcon.vue'
import { useAuthScreen } from '@/composables/useAuthScreen'

const { go } = useAuthScreen()

const features = [
  {
    icon: 'travel_explore',
    title: 'Browse local leads',
    text: 'Find restaurants, hotels and local service businesses in your area.',
    meta: ['Coverage', 'DNH region'],
  },
  {
    icon: 'checklist',
    title: 'Track every lead',
    text: 'Mark each lead as Contacted, In Talks, Won or Lost and keep private notes.',
    meta: ['Pipeline', '7 stages'],
  },
  {
    icon: 'folder_managed',
    title: 'Private workspace',
    text: 'One place for your clients, projects, services and blog.',
    meta: ['Access', 'Owner only'],
  },
]
</script>

<template>
  <div class="flex h-full flex-col justify-between gap-8 p-5 sm:p-10">
    <span
      class="pointer-events-none absolute -top-6 -right-2 font-display text-[11rem] leading-none font-bold text-white/5 select-none"
      aria-hidden="true"
      >LS</span
    >
    <div class="relative flex flex-wrap items-center justify-between gap-3">
      <span class="t-micro flex items-center gap-2 border-2 border-white px-3 py-1.5">
        <span class="size-3 border border-white bg-[#5bdda5]" aria-hidden="true" />
        Built for Indian freelancers
      </span>
      <span class="t-micro bg-plinth-accent px-3 py-2 text-[#231b00]">Free to use // No fees</span>
    </div>

    <div class="relative">
      <h2 class="t-display">
        Find local clients.<br />
        <span
          class="inline-block border-b-4 border-plinth-accent bg-plinth-deep px-2 text-plinth-accent"
        >
          Track every lead.
        </span>
      </h2>
      <p class="mt-5 max-w-xl text-base text-plinth-muted sm:text-lg">
        Browse local businesses that may need your skills, save the ones you like and keep notes as
        you reach out.
      </p>
    </div>

    <ul class="relative grid gap-3 md:grid-cols-3">
      <li
        v-for="(feature, index) in features"
        :key="feature.title"
        class="flex flex-col justify-between gap-4 border-2 border-white bg-plinth-deep p-3"
      >
        <div>
          <div class="flex items-center justify-between text-plinth-accent">
            <span class="t-micro">Index // 0{{ index + 1 }}</span>
            <BaseIcon :name="feature.icon" />
          </div>
          <h3 class="t-h3 mt-3 uppercase">{{ feature.title }}</h3>
          <p class="mt-2 text-[13px] leading-snug text-plinth-muted">{{ feature.text }}</p>
        </div>
        <p
          class="t-micro flex justify-between gap-2 border-t border-white/25 pt-3 text-plinth-muted"
        >
          <span>{{ feature.meta[0] }}</span>
          <span class="text-white">{{ feature.meta[1] }}</span>
        </p>
      </li>
    </ul>

    <button
      type="button"
      class="relative flex w-full items-center gap-3 border-2 border-white bg-plinth-deep p-3 text-left hover:bg-[#003f60]"
      @click="go('forgot-password')"
    >
      <span
        class="flex size-10 shrink-0 items-center justify-center bg-plinth-accent text-[#231b00]"
      >
        <BaseIcon name="key" />
      </span>
      <span class="min-w-0 flex-1">
        <span class="t-label block">Forgot your password?</span>
        <span class="block text-[13px] text-plinth-muted">
          Reset it with a one-time code for your account email.
        </span>
      </span>
      <BaseIcon name="arrow_forward" class="text-plinth-accent" />
    </button>
  </div>
</template>
