<script setup>
// The services catalogue: private pitch material for reaching local businesses. Each card is one
// proposition; the Pitch composer on the right fills a proposition's pitch with a lead's details
// to copy. Nothing is sent from here. The services are read from and saved on the server
// (stores/services.js); Add / Edit open the service form.
import { computed, ref } from 'vue'
import { RouterLink } from 'vue-router'

import PageSkeleton from '@/components/skeletons/PageSkeleton.vue'
import { fillPitch } from '@/components/services/pitch'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseChip from '@/components/ui/BaseChip.vue'
import BaseField from '@/components/ui/BaseField.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import ConfirmDialog from '@/components/ui/ConfirmDialog.vue'
import EmptyState from '@/components/ui/EmptyState.vue'
import { useFirstLoad } from '@/composables/useFirstLoad'
import { useClipboard } from '@/composables/useClipboard'
import { useKeptList } from '@/composables/useKeptList'
import { useToast } from '@/composables/useToast'
import { TERRITORY } from '@/data/constants'
import { useLeadsStore } from '@/stores/leads'
import { useProfileStore } from '@/stores/profile'
import { useServicesStore } from '@/stores/services'
import { pad2, plural, whatsappHref } from '@/utils/format'

const store = useServicesStore()
// The first load of this page: nothing stored yet, so the whole page shows as a skeleton.
const loading = useFirstLoad(
  () => store.status,
  () => store.items.length > 0,
)
store.load()
const profileStore = useProfileStore()
const copy = useClipboard()
const toast = useToast()

const TAG_TONES = ['accent', 'success', 'neutral']

// The leads to pitch to: those still open.
const leads = useLeadsStore()
leads.load()
useKeptList(() => {
  store.load()
  leads.load()
})
const leadOptions = computed(() => [
  { value: '', label: 'No specific lead' },
  ...leads.open.map((item) => ({ value: item.id, label: `${item.name} (${item.city})` })),
])
// null until one is picked, which means the first; '' is "No specific lead".
const leadId = ref(null)
const lead = computed(() => {
  if (leadId.value === '') return undefined
  return leads.open.find((item) => item.id === leadId.value) ?? leads.open[0]
})

const serviceId = ref('')
// The chosen one, or the first when it was deleted.
const service = computed(() => store.byId(serviceId.value) ?? store.items[0])
const serviceOptions = computed(() =>
  store.items.map((item) => ({ value: item.id, label: item.title })),
)

const pitch = computed(() =>
  service.value ? fillPitch(service.value.pitch, lead.value, profileStore.profile) : '',
)
const words = (item) => item.pitch.trim().split(/\s+/).length

// Counting a copy is a side note: if the server cannot be reached the copy still worked.
async function countCopy(id) {
  const result = await store.markUsed(id)
  if (!result.ok) toast.error(`The copy was not counted: ${result.error}`)
}

async function copyProposition(item) {
  const text = `${item.title}\n\nDeliverable: ${item.solution}\n\n${item.hook}`
  if (await copy(text, 'Proposition copied')) await countCopy(item.id)
}

async function copyPitch() {
  if (await copy(pitch.value, 'Pitch copied')) await countCopy(service.value.id)
}

// The service waiting for "Delete" to be confirmed.
const pending = ref(null)
const deleting = ref(false)
async function confirmDelete() {
  deleting.value = true
  const result = await store.remove(pending.value.id)
  deleting.value = false
  if (!result.ok) return toast.error(result.error)
  pending.value = null
  toast.success('Service deleted')
}
</script>

<template>
  <PageSkeleton
    v-if="loading"
    label="Loading your services…"
    :filters="false" body="cards"
  />
  <div v-else class="shell flex flex-col gap-6 py-6">
    <header class="card p-5 sm:p-6">
      <div class="flex flex-wrap items-center justify-between gap-5">
        <div class="min-w-0">
          <p class="flex flex-wrap items-center gap-3">
            <BaseChip tone="primary" solid>Service register</BaseChip>
            <span class="t-micro text-success">[DNH commerce]</span>
          </p>
          <h1 class="t-display mt-3">Services // The catalogue</h1>
          <p class="mt-2 max-w-2xl text-muted">
            Standard service propositions and copyable pitches for reaching clients across
            {{ TERRITORY }}.
          </p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
          <p class="t-label flex min-h-12 items-center gap-2 border-2 border-line px-4">
            <span class="size-2.5 bg-success" aria-hidden="true" />
            {{ pad2(store.items.length) }}
            {{ store.items.length === 1 ? 'service' : 'services' }} registered
          </p>
          <BaseButton variant="primary" size="lg" icon="add_box" :to="{ name: 'service-new' }"
            >Add service</BaseButton
          >
        </div>
      </div>
      <p
        class="t-micro mt-5 flex flex-wrap justify-between gap-2 border-t-2 border-line pt-3 text-muted"
      >
        <span>Format: B2B outreach</span>
        <span>Private use · No checkout · Messages sent outside the app</span>
        <span>Silvassa · Amli · Khanvel · Bhilad</span>
      </p>
    </header>

    <EmptyState
      v-if="store.status === 'error' && !store.items.length"
      icon="cloud_off"
      eyebrow="Not loaded"
      title="Your services could not be loaded"
      message="Check your connection and try again."
    >
      <BaseButton variant="primary" @click="store.load()">Try again</BaseButton>
    </EmptyState>


    <EmptyState
      v-else-if="!store.items.length"
      icon="folder_off"
      title="No services registered"
      message="Create your first service proposition to compose pitches for local leads."
    >
      <BaseButton variant="primary" icon="add" :to="{ name: 'service-new' }"
        >Add first service</BaseButton
      >
    </EmptyState>

    <div v-else class="grid items-start gap-6 lg:grid-cols-12">
      <ol class="flex min-w-0 flex-col gap-5 lg:col-span-8">
        <li v-for="(item, index) in store.items" :key="item.id" class="card">
          <div class="flex flex-wrap items-center gap-3 border-b-2 border-line bg-raised px-4 py-2">
            <span class="font-display text-2xl font-bold text-link">{{ pad2(index + 1) }}</span>
            <div class="min-w-0 flex-1 basis-56">
              <p class="flex flex-wrap gap-1.5">
                <BaseChip
                  v-for="(tag, tagIndex) in item.tags.slice(0, TAG_TONES.length)"
                  :key="tag"
                  :tone="TAG_TONES[tagIndex]"
                  >{{ tag }}</BaseChip
                >
              </p>
              <h2 class="t-h2 mt-1">
                <RouterLink
                  :to="{ name: 'service-detail', params: { id: item.id } }"
                  class="inline-block text-link underline decoration-2 underline-offset-4 transition-transform hover:translate-x-1"
                  >{{ item.title }}
                  <BaseIcon name="arrow_forward" :size="18" class="align-middle"
                /></RouterLink>
              </h2>
            </div>
            <span class="t-micro text-success">Ready to send</span>
          </div>

          <div class="px-4 py-3">
            <p class="line-clamp-3 text-sm">{{ item.description || item.summary }}</p>
            <ul
              v-if="item.points?.length"
              class="mt-3 grid gap-x-6 gap-y-1.5 text-[13px] md:grid-cols-2"
            >
              <li v-for="point in item.points" :key="point" class="flex items-start gap-2">
                <span class="mt-1.5 size-2 shrink-0 bg-link" aria-hidden="true" />
                <span>{{ point }}</span>
              </li>
            </ul>
          </div>

          <div class="flex flex-wrap items-center justify-between gap-3 border-t-2 border-line px-4 py-2">
            <div class="flex flex-wrap gap-3">
              <BaseButton
                variant="primary"
                size="sm"
                icon="content_copy"
                @click="copyProposition(item)"
                >Copy proposition</BaseButton
              >
              <BaseButton size="sm" icon="preview"
                >Preview<span class="sr-only"> {{ item.title }}</span></BaseButton
              >
              <BaseButton
                size="sm"
                icon="tune"
                :to="{ name: 'service-edit', params: { id: item.id } }"
                >Edit<span class="sr-only"> {{ item.title }}</span></BaseButton
              >
              <BaseButton variant="danger" size="sm" icon="delete" @click="pending = item"
                >Delete<span class="sr-only"> {{ item.title }}</span></BaseButton
              >
            </div>
            <p class="flex flex-wrap items-center gap-3">
              <BaseChip>Pitch: {{ plural(words(item), 'word') }}</BaseChip>
              <span class="t-micro text-muted">Copied {{ plural(item.uses ?? 0, 'time') }}</span>
            </p>
          </div>
        </li>
      </ol>

      <aside class="flex min-w-0 flex-col gap-5 lg:sticky lg:top-20 lg:col-span-4">
        <section class="card" aria-labelledby="composer">
          <div
            class="flex items-center justify-between gap-2 border-b-2 border-line bg-plinth px-4 py-3 text-plinth-ink"
          >
            <h2 id="composer" class="t-h2 flex items-center gap-2 text-base!">
              <BaseIcon name="send_and_archive" class="text-plinth-accent" /> Pitch composer
            </h2>
            <span class="t-micro bg-plinth-accent px-2 text-[#231b00]">Outreach</span>
          </div>
          <div class="flex flex-col gap-4 p-4">
            <BaseField
              :model-value="lead?.id ?? ''"
              label="Step 1: Select lead"
              as="select"
              :options="leadOptions"
              @update:model-value="leadId = $event"
            />
            <BaseField
              :model-value="service.id"
              label="Step 2: Attach proposition"
              as="select"
              :options="serviceOptions"
              @update:model-value="serviceId = $event"
            />
            <div>
              <p class="t-micro mb-1.5 flex justify-between">
                <span class="flex items-center gap-1 text-accent-ink"
                  ><BaseIcon name="preview" :size="15" /> Live message</span
                >
                <span class="text-muted">{{ plural(pitch.length, 'character') }}</span>
              </p>
              <p
                class="max-h-72 overflow-y-auto border-2 border-line bg-well p-3 text-sm whitespace-pre-line"
                tabindex="0"
              >
                {{ pitch }}
              </p>
            </div>
            <BaseButton variant="primary" size="lg" icon="forward_to_inbox" block @click="copyPitch"
              >Copy complete pitch</BaseButton
            >
            <BaseButton
              v-if="lead?.whatsapp"
              icon="chat"
              :href="whatsappHref(lead.whatsapp, pitch)"
              block
              >Open in WhatsApp</BaseButton
            >
            <p class="t-micro flex items-center gap-1 text-success">
              <BaseIcon name="bolt" :size="14" /> Paste into WhatsApp or email. Nothing is sent
              automatically.
            </p>
          </div>
        </section>
      </aside>
    </div>

    <ConfirmDialog
      :open="Boolean(pending)"
      :title="`Delete “${pending?.title ?? ''}”?`"
      message="This service is removed for good."
      :busy="deleting"
      @confirm="confirmDelete"
      @cancel="pending = null"
    />
  </div>
</template>
