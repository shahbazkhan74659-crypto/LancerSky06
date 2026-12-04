<script setup>
// What only a "Frontend & Website" freelance entry shows.
import { computed } from 'vue'

import BaseIcon from '@/components/ui/BaseIcon.vue'
import { filled } from '@/utils/experience'
import { displayUrl, plural } from '@/utils/format'

import CheckList from './CheckList.vue'
import DetailCard from './DetailCard.vue'
import ImageStandIn from './ImageStandIn.vue'
import OutcomeBlock from './OutcomeBlock.vue'
import QuoteCard from './QuoteCard.vue'
import TagList from './TagList.vue'

const props = defineProps({ entry: { type: Object, required: true } })

const work = computed(() => props.entry.freelance)
const deliverables = computed(() => filled(work.value.deliverables))
const metrics = computed(() => filled(work.value.websiteMetrics))
const hasPage = computed(() => Boolean(work.value.screenshot || work.value.liveUrl))
const hasStack = computed(() => Boolean(work.value.stack?.length || metrics.value.length))
</script>

<template>
  <div v-if="hasPage || hasStack" class="grid gap-6 lg:grid-cols-12">
    <DetailCard
      v-if="hasPage"
      title="Screenshot"
      :meta="work.liveUrl ? 'Live build' : ''"
      :class="hasStack ? 'lg:col-span-8' : 'lg:col-span-12'"
    >
      <!-- A browser frame around the picture, with the live address. -->
      <div class="flex flex-col border-2 border-line">
        <p
          v-if="work.liveUrl"
          class="flex items-center gap-2 border-b-2 border-line bg-well px-3 py-2"
        >
          <BaseIcon name="lock" :size="15" class="shrink-0 text-subtle" />
          <a
            :href="work.liveUrl"
            target="_blank"
            rel="noopener noreferrer"
            class="t-data min-w-0 break-all text-link underline"
            >{{ displayUrl(work.liveUrl) }}</a
          >
        </p>
        <div v-if="work.screenshot" class="flex">
          <ImageStandIn :image="work.screenshot" :title="entry.title" icon="desktop_windows" />
        </div>
      </div>
    </DetailCard>
    <DetailCard
      v-if="hasStack"
      title="Build stack"
      meta="Web & speed"
      :class="hasPage ? 'lg:col-span-4' : 'lg:col-span-12'"
    >
      <ul v-if="metrics.length" class="grid grid-cols-2 gap-3">
        <li v-for="metric in metrics" :key="metric.id" class="border-2 border-line bg-well p-3">
          <p class="t-micro text-muted">{{ metric.label }}</p>
          <p class="font-display text-3xl font-bold break-words text-primary">{{ metric.value }}</p>
        </li>
      </ul>
      <TagList v-if="work.stack?.length" :tags="work.stack" />
    </DetailCard>
  </div>

  <div v-if="work.brief || deliverables.length" class="grid gap-6 lg:grid-cols-12">
    <QuoteCard
      v-if="work.brief"
      :text="work.brief"
      :class="deliverables.length ? 'lg:col-span-4' : 'lg:col-span-12'"
    />
    <DetailCard
      v-if="deliverables.length"
      title="Deliverables"
      :meta="plural(deliverables.length, 'item', 'items')"
      :class="work.brief ? 'lg:col-span-8' : 'lg:col-span-12'"
    >
      <CheckList :items="deliverables" columns />
    </DetailCard>
  </div>

  <OutcomeBlock v-if="work.outcome" :text="work.outcome" />
</template>
