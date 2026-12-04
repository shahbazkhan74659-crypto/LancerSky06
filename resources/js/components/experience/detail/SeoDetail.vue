<script setup>
// What only a "Client Projects & SEO" freelance entry shows.
import { computed } from 'vue'

import BaseChip from '@/components/ui/BaseChip.vue'
import { filled } from '@/utils/experience'
import { pad2, plural } from '@/utils/format'

import CheckList from './CheckList.vue'
import DetailCard from './DetailCard.vue'
import OutcomeBlock from './OutcomeBlock.vue'
import QuoteCard from './QuoteCard.vue'
import StatBlocks from './StatBlocks.vue'
import TagList from './TagList.vue'

const props = defineProps({ entry: { type: Object, required: true } })

const work = computed(() => props.entry.freelance)
const metrics = computed(() => filled(work.value.seoMetrics))
const clients = computed(() => filled(work.value.clients))
const deliverables = computed(() =>
  filled(work.value.seoDeliverables).map((row) => ({ id: row.id, title: row.text })),
)
const hasSeo = computed(() => Boolean(deliverables.value.length || work.value.seoTags?.length))
</script>

<template>
  <section v-if="metrics.length" aria-label="Result metrics">
    <StatBlocks :items="metrics" />
  </section>

  <div v-if="clients.length || hasSeo" class="grid gap-6 lg:grid-cols-12">
    <DetailCard
      v-if="clients.length"
      title="Small client projects"
      :meta="plural(clients.length, 'firm', 'firms')"
      :class="hasSeo ? 'lg:col-span-7' : 'lg:col-span-12'"
    >
      <ol class="flex flex-col gap-4">
        <li
          v-for="(client, index) in clients"
          :key="client.id"
          class="flex flex-wrap items-start gap-4 border-b-2 border-line pb-4 last:border-b-0 last:pb-0"
        >
          <span class="t-h3 text-link">{{ pad2(index + 1) }}</span>
          <div class="min-w-0 flex-1">
            <h3 class="t-h3 break-words">{{ client.name }}</h3>
            <p v-if="client.description" class="text-sm break-words text-muted">
              {{ client.description }}
            </p>
          </div>
          <BaseChip v-if="client.result" tone="success">{{ client.result }}</BaseChip>
        </li>
      </ol>
    </DetailCard>
    <DetailCard
      v-if="hasSeo"
      title="SEO deliverables"
      :meta="plural(deliverables.length, 'item', 'items')"
      :class="clients.length ? 'lg:col-span-5' : 'lg:col-span-12'"
    >
      <CheckList v-if="deliverables.length" :items="deliverables" />
      <TagList v-if="work.seoTags?.length" :tags="work.seoTags" />
    </DetailCard>
  </div>

  <div v-if="work.brief || work.outcome" class="grid gap-6 lg:grid-cols-2">
    <QuoteCard v-if="work.brief" :text="work.brief" />
    <OutcomeBlock v-if="work.outcome" :text="work.outcome" />
  </div>
</template>
