<script setup>
import BaseIcon from '@/components/ui/BaseIcon.vue'

const rules = [
  {
    icon: 'timer',
    title: 'Expires in 10 minutes',
    tag: 'Time-bound',
    text: 'Each code is only valid for a short time.',
  },
  {
    icon: 'pin',
    title: 'Works once',
    tag: 'Single use',
    text: 'Every code can be used a single time and cannot be reused.',
  },
  {
    icon: 'shield',
    title: 'Keep it private',
    tag: 'Only you',
    text: 'LancerSky will never ask you to share or forward your verification code.',
  },
]
</script>

<template>
  <div class="flex h-full flex-col justify-between gap-8 p-5 sm:p-10 lg:gap-5 lg:py-7">
    <div class="flex flex-wrap items-center gap-3">
      <span class="t-micro flex items-center gap-1.5 bg-plinth-accent px-3 py-1.5 text-[#231b00]">
        <BaseIcon name="lock" :size="14" /> Secure sign-in
      </span>
      <span class="t-micro flex items-center gap-1.5 border-2 border-white px-3 py-1">
        <BaseIcon name="verified_user" :size="14" /> Free to use
      </span>
    </div>

    <div>
      <h2 class="t-display">
        Reset your password.<br />
        <span class="inline-block bg-plinth-accent px-2 text-[#06101a]">Get back to work.</span>
      </h2>
      <p class="mt-5 max-w-xl text-base text-plinth-muted sm:text-lg">
        Confirm your email with a one-time code, then choose a new password if you need one.
      </p>
    </div>

    <ul class="flex flex-col gap-4 lg:gap-3">
      <li
        v-for="rule in rules"
        :key="rule.title"
        class="flex items-start gap-4 border-2 border-white bg-plinth-deep p-4 lg:py-3 shadow-[5px_5px_0_0_rgb(0_0_0/35%)]"
      >
        <span
          class="flex size-12 shrink-0 items-center justify-center border-2 border-black/50 bg-white text-plinth"
        >
          <BaseIcon :name="rule.icon" :size="24" />
        </span>
        <div class="min-w-0 flex-1">
          <div class="flex flex-wrap items-center justify-between gap-2">
            <h3 class="t-h3">{{ rule.title }}</h3>
            <span class="t-micro bg-black/30 px-2 py-0.5 text-plinth-accent">{{ rule.tag }}</span>
          </div>
          <p class="mt-1 text-sm text-plinth-muted">{{ rule.text }}</p>
        </div>
      </li>
    </ul>

    <p class="t-micro flex items-center gap-2 border-t-2 border-white/20 pt-4 text-plinth-muted">
      <span class="size-2.5 bg-[#5bdda5]" aria-hidden="true" />
      Silvassa · Dadra &amp; Nagar Haveli
    </p>
  </div>
</template>
