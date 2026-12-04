<script setup>
// What only a "Logo, Thumbnail & Video" freelance entry shows.
import { computed } from 'vue'

import { filled } from '@/utils/experience'
import { pad2, plural } from '@/utils/format'

import CheckList from './CheckList.vue'
import DetailCard from './DetailCard.vue'
import ImageStandIn from './ImageStandIn.vue'
import OutcomeBlock from './OutcomeBlock.vue'
import QuoteCard from './QuoteCard.vue'
import TagList from './TagList.vue'

const props = defineProps({ entry: { type: Object, required: true } })

const work = computed(() => props.entry.freelance)
const deliverables = computed(() => filled(work.value.deliverables))
// A caption typed without a picture is still shown.
const gallery = computed(() => (work.value.gallery ?? []).filter((s) => s.image || s.caption))
const images = computed(() => gallery.value.filter((slot) => slot.image).length)
</script>

<template>
  <QuoteCard v-if="work.brief" :text="work.brief" />

  <div v-if="deliverables.length || gallery.length" class="grid gap-6 lg:grid-cols-12">
    <DetailCard
      v-if="deliverables.length"
      title="Deliverables"
      :meta="plural(deliverables.length, 'item', 'items')"
      :class="gallery.length ? 'lg:col-span-5' : 'lg:col-span-12'"
    >
      <CheckList :items="deliverables" />
    </DetailCard>
    <DetailCard
      v-if="gallery.length"
      title="Work gallery"
      :meta="plural(images, 'image', 'images')"
      :class="deliverables.length ? 'lg:col-span-7' : 'lg:col-span-12'"
    >
      <ul class="grid gap-4 sm:grid-cols-2">
        <li v-for="(slot, index) in gallery" :key="slot.id" class="flex min-w-0 flex-col gap-2">
          <div v-if="slot.image" class="flex">
            <ImageStandIn :image="slot.image" :title="`Figure ${pad2(index + 1)}`" />
          </div>
          <p
            v-else
            class="flex aspect-video items-center justify-center border-2 border-dashed border-line bg-well p-4 text-center text-sm text-muted"
          >
            No image added
          </p>
          <p v-if="slot.caption" class="text-sm break-words text-muted">{{ slot.caption }}</p>
        </li>
      </ul>
    </DetailCard>
  </div>

  <DetailCard v-if="work.services?.length" title="Services provided">
    <TagList :tags="work.services" />
  </DetailCard>

  <OutcomeBlock v-if="work.outcome" :text="work.outcome" />
</template>
