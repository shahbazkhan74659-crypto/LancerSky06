<script setup>
// The cards of the three Freelance forms. `kind` picks which cards show and in what order (see
// FREELANCE_CARDS), so the cards the sub-types share are written once. `form` is the parent's
// reactive object and the inputs write straight into it.
import BaseField from '@/components/ui/BaseField.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import RepeatList from '@/components/ui/RepeatList.vue'
import SectionHead from '@/components/ui/SectionHead.vue'
import TagInput from '@/components/ui/TagInput.vue'
import { pad2 } from '@/utils/format'

import {
  FREELANCE_CARDS,
  FREELANCE_LIMITS,
  newClientProject,
  newDeliverable,
  newMetric,
  newSeoDeliverable,
} from './freelanceForm'
import ImageAttach from './ImageAttach.vue'

defineProps({
  form: { type: Object, required: true },
  kind: { type: String, required: true },
  // Messages by "list.rowId.field", shown after Save is pressed.
  errors: { type: Object, default: () => ({}) },
})

const HEADINGS = {
  brief: ['Client brief', 'What the client asked you to solve.'],
  deliverables: ['Deliverables', 'What you handed over to the client.'],
  gallery: ['Work gallery', 'Optional. Up to four pictures of the work, each with a caption.'],
  services: ['Services provided', 'The kinds of work you did on this project.'],
  outcome: ['Client outcome', 'Optional. One sentence on what the client got out of it.'],
  screenshot: ['Screenshot', 'Optional. A picture of the finished page and its live address.'],
  stack: ['Build stack & metrics', 'The technologies used and up to two performance figures.'],
  results: ['Result metrics', 'Optional. Up to three figures that show what improved.'],
  clients: ['Small client projects', 'Optional. Each firm you worked for and the result.'],
  seo: ['SEO deliverables', 'The SEO work you delivered and the tags that describe it.'],
}
</script>

<template>
  <section v-for="(card, position) in FREELANCE_CARDS[kind]" :key="card" class="card">
    <SectionHead
      :index="pad2(position + 3)"
      :title="HEADINGS[card][0]"
      :subtitle="HEADINGS[card][1]"
    />
    <div class="flex flex-col gap-5 p-5">
      <BaseField
        v-if="card === 'brief'"
        v-model="form.brief"
        label="Client brief"
        hide-label
        as="textarea"
        rows="3"
        counter
        :maxlength="FREELANCE_LIMITS.brief"
        placeholder="Quote or summarize what the client asked for..."
      />

      <RepeatList
        v-else-if="card === 'deliverables'"
        v-model="form.deliverables"
        :create="newDeliverable"
        :max="FREELANCE_LIMITS.deliverables"
        noun="deliverable"
      >
        <template #default="{ item }">
          <div class="grid gap-4 md:grid-cols-[18rem_minmax(0,1fr)]">
            <BaseField
              v-model="item.title"
              :error="errors[`deliverables.${item.id}.title`]"
              label="Deliverable title"
              maxlength="80"
              placeholder="e.g. Primary wordmark and stamp"
            />
            <BaseField
              v-model="item.note"
              label="Note"
              maxlength="160"
              placeholder="Short description of files, format or scope..."
            />
          </div>
        </template>
      </RepeatList>

      <template v-else-if="card === 'gallery'">
        <div class="grid gap-4 md:grid-cols-2">
          <div
            v-for="(slot, index) in form.gallery"
            :key="slot.id"
            class="flex min-w-0 flex-col gap-3 border-2 border-line bg-well p-3"
          >
            <p class="t-micro text-link">Image {{ pad2(index + 1) }}</p>
            <ImageAttach v-model="slot.image" label="Drop or select an image" hide-note />
            <p
              v-if="errors[`gallery.${slot.id}.image`]"
              class="t-micro flex items-center gap-1 text-danger"
              tabindex="-1"
              data-invalid
            >
              <BaseIcon name="error" :size="14" /> {{ errors[`gallery.${slot.id}.image`] }}
            </p>
            <BaseField
              v-model="slot.caption"
              :label="`Caption for image ${index + 1}`"
              hide-label
              maxlength="80"
              placeholder="Caption..."
            />
          </div>
        </div>
        <p class="flex gap-2 border-l-4 border-primary bg-well p-3 text-[13px] text-muted">
          <BaseIcon name="lock" :size="16" /> Private. Only you will see these. Nothing is saved
          yet.
        </p>
      </template>

      <TagInput
        v-else-if="card === 'services'"
        v-model="form.services"
        label="Service tags"
        noun="tags"
        placeholder="Add a service (e.g. Logo design, Video editing)..."
      />

      <BaseField
        v-else-if="card === 'outcome'"
        v-model="form.outcome"
        label="Client outcome"
        hide-label
        as="textarea"
        rows="2"
        counter
        :maxlength="FREELANCE_LIMITS.outcome"
        placeholder="One clear sentence about the result after delivery..."
      />

      <template v-else-if="card === 'screenshot'">
        <ImageAttach v-model="form.screenshot" label="Drop or select a screenshot" />
        <BaseField
          v-model="form.liveUrl"
          label="Live page URL"
          type="url"
          icon="link"
          placeholder="https://example.in/rooms"
        />
      </template>

      <template v-else-if="card === 'stack'">
        <TagInput
          v-model="form.stack"
          label="Stack tags"
          noun="tags"
          placeholder="Add a technology (e.g. Vue.js, Tailwind CSS)..."
        />
        <RepeatList
          v-model="form.websiteMetrics"
          :create="newMetric"
          :max="FREELANCE_LIMITS.websiteMetrics"
          noun="metric"
        >
          <template #default="{ item }">
            <div class="grid gap-4 md:grid-cols-[minmax(0,1fr)_14rem]">
              <BaseField
                v-model="item.label"
                :error="errors[`websiteMetrics.${item.id}.label`]"
                label="Label"
                maxlength="40"
                placeholder="e.g. Mobile load time"
              />
              <BaseField
                v-model="item.value"
                :error="errors[`websiteMetrics.${item.id}.value`]"
                label="Value" maxlength="12" placeholder="e.g. 1.1s" />
            </div>
          </template>
        </RepeatList>
      </template>

      <RepeatList
        v-else-if="card === 'results'"
        v-model="form.seoMetrics"
        :create="newMetric"
        :max="FREELANCE_LIMITS.seoMetrics"
        noun="metric"
      >
        <template #default="{ item }">
          <div class="grid gap-4 md:grid-cols-[minmax(0,1fr)_14rem]">
            <BaseField
              v-model="item.label"
              :error="errors[`seoMetrics.${item.id}.label`]"
              label="Label"
              maxlength="40"
              placeholder="e.g. Top-3 local rankings"
            />
            <BaseField
              v-model="item.value"
              :error="errors[`seoMetrics.${item.id}.value`]"
              label="Value" maxlength="12" placeholder="e.g. 14" />
            <BaseField
              v-model="item.note"
              class="md:col-span-2"
              label="Note"
              maxlength="120"
              placeholder="Short context on keywords or calls..."
            />
          </div>
        </template>
      </RepeatList>

      <RepeatList
        v-else-if="card === 'clients'"
        v-model="form.clients"
        :create="newClientProject"
        :max="FREELANCE_LIMITS.clients"
        noun="client"
      >
        <template #default="{ item }">
          <div class="grid gap-4 md:grid-cols-[minmax(0,1fr)_14rem]">
            <BaseField
              v-model="item.name"
              :error="errors[`clients.${item.id}.name`]"
              label="Client name"
              maxlength="80"
              placeholder="e.g. Surat Packaging Co."
            />
            <BaseField
              v-model="item.result"
              label="Rank / result"
              maxlength="20"
              placeholder="e.g. Rank #2"
            />
            <BaseField
              v-model="item.description"
              class="md:col-span-2"
              label="Description"
              maxlength="160"
              placeholder="e.g. Product page and local schema"
            />
          </div>
        </template>
      </RepeatList>

      <template v-else-if="card === 'seo'">
        <RepeatList
          v-model="form.seoDeliverables"
          :create="newSeoDeliverable"
          :max="FREELANCE_LIMITS.seoDeliverables"
          noun="SEO deliverable"
        >
          <template #default="{ item, index }">
            <BaseField
              v-model="item.text"
              :label="`SEO deliverable ${index + 1}`"
              hide-label
              maxlength="160"
              placeholder="e.g. Technical crawl audit, canonicals and XML sitemaps"
            />
          </template>
        </RepeatList>
        <TagInput
          v-model="form.seoTags"
          label="SEO &amp; service tags"
          noun="tags"
          placeholder="Add a tag (e.g. Technical SEO, Schema)..."
        />
      </template>
    </div>
  </section>
</template>
