<script setup>
// The Clients page: every lead and client in one register, as a table with a side panel or as a
// board by status. The leads are read from and saved on the server (stores/leads.js).
import { computed, ref } from 'vue'
import { RouterLink, useRoute, useRouter } from 'vue-router'

import PageSkeleton from '@/components/skeletons/PageSkeleton.vue'
import FollowUpDialog from '@/components/leads/FollowUpDialog.vue'
import StatusChip from '@/components/leads/StatusChip.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseChip from '@/components/ui/BaseChip.vue'
import BaseField from '@/components/ui/BaseField.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import EmptyState from '@/components/ui/EmptyState.vue'
import SegmentedControl from '@/components/ui/SegmentedControl.vue'
import { useFirstLoad } from '@/composables/useFirstLoad'
import { useKeptList } from '@/composables/useKeptList'
import { useToast } from '@/composables/useToast'
import { CATEGORIES, CITIES, CLOSED_STAGES, LEAD_STAGES, TERRITORY } from '@/data/constants'
import { useLeadsStore } from '@/stores/leads'
import { formatDate, formatDateTime, relativeDay, toISODate } from '@/utils/dates'
import { formatINR, pad2, telHref } from '@/utils/format'

const store = useLeadsStore()
// The first load of this page: nothing stored yet, so the whole page shows as a skeleton.
const loading = useFirstLoad(
  () => store.status,
  () => store.leads.length > 0,
)
store.load()
useKeptList(() => store.load())
const toast = useToast()
const route = useRoute()
const router = useRouter()
const today = toISODate()

// Filters live in the address, so they survive Back and a reload.
const param = (key, fallback = '') =>
  computed({
    get: () => String(route.query[key] ?? fallback),
    set: (value) =>
      router.replace({ query: { ...route.query, [key]: value && value !== fallback ? value : undefined } }),
  })
const segment = param('segment', 'all')
const status = param('status')
const category = param('category')
const city = param('city')
const search = param('q')
const view = param('view', 'table')

const segments = computed(() => [
  { id: 'all', label: 'All records', icon: 'folder_shared', count: store.leads.length },
  { id: 'active', label: 'Active leads', icon: 'contact_mail', count: store.active.length },
  { id: 'won', label: 'Won clients', icon: 'verified', count: store.clients.length },
])

const inSegment = (lead) => {
  if (segment.value === 'won') return lead.status === 'won'
  if (segment.value === 'active') return store.active.includes(lead)
  return true
}

const filtered = computed(() => {
  const term = search.value.trim().toLowerCase()
  return store.leads.filter(
    (lead) =>
      inSegment(lead) &&
      (!status.value || lead.status === status.value) &&
      (!category.value || lead.category === category.value) &&
      (!city.value || lead.city === city.value) &&
      (!term ||
        [lead.name, lead.contact, lead.code, ...lead.needs].join(' ').toLowerCase().includes(term)),
  )
})

// The lead in the side panel: the one clicked, or the one just edited (the form passes its id).
// None at first, or when it is filtered away.
// Ids are kept as text: the form passes one from the address.
const selectedId = ref(String(router.options.history.state.selected ?? ''))
const selected = computed(() =>
  filtered.value.find((lead) => String(lead.id) === selectedId.value),
)
// Clicking the selected row again deselects it.
const toggleSelected = (id) =>
  (selectedId.value = selectedId.value === String(id) ? '' : String(id))

// The dropdown on a board card. If the server refuses, it goes back to the old stage.
async function move(lead, event) {
  const result = await store.setStatus(lead.id, event.target.value)
  if (result.ok) return
  event.target.value = lead.status
  toast.error(result.error)
}

const hasFilters = computed(() =>
  ['segment', 'status', 'category', 'city', 'q'].some((key) => route.query[key]),
)
const reset = () => router.replace({ query: view.value === 'board' ? { view: 'board' } : {} })

const columns = computed(() =>
  LEAD_STAGES.map((stage) => ({
    ...stage,
    items: filtered.value.filter((lead) => lead.status === stage.id),
  })),
)

const note = (lead) =>
  lead.notes[0]?.text || lead.followUpNote || lead.description || 'No notes yet.'

const followUpColor = (lead) => {
  if (lead.followUp && lead.followUp < today) return 'text-danger'
  return lead.followUp === today ? 'text-accent-ink' : 'text-muted'
}

const scheduling = ref(false)

const STAGE_TEXT = {
  primary: 'text-link border-primary/60',
  violet: 'text-violet border-violet/60',
  teal: 'text-teal border-teal/60',
  accent: 'text-accent-ink border-accent-ink/60',
  success: 'text-success border-success/60',
  danger: 'text-danger border-danger/60',
  neutral: 'text-muted border-line',
}
</script>

<template>
  <PageSkeleton
    v-if="loading"
    label="Loading your leads…"
    body="table" :filters="false" :figures="1"
  />
  <div v-else class="shell flex flex-col gap-5 py-6">
    <section class="card">
      <div class="flex flex-wrap items-center justify-between gap-5 p-5 sm:p-6">
        <div class="min-w-0">
          <p class="t-micro flex items-center gap-2 text-link">
            <span class="size-2.5 bg-primary" aria-hidden="true" /> Register // {{ TERRITORY }}
          </p>
          <h1 class="t-display mt-2">My register // Leads &amp; clients</h1>
        </div>
        <div class="flex flex-wrap items-center gap-4">
          <p class="flex items-end gap-2 border-2 border-line bg-raised px-4 py-2 font-display">
            <span class="text-4xl font-bold text-link">{{ pad2(store.leads.length) }}</span>
            <span class="t-micro pb-1.5 text-muted">Total records</span>
          </p>
          <BaseButton variant="primary" size="lg" icon="add" :to="{ name: 'lead-new' }"
            >Add lead</BaseButton
          >
        </div>
      </div>
      <div class="flex flex-wrap gap-3 px-5 pb-5 sm:px-6" role="group" aria-label="Record type">
        <button
          v-for="item in segments"
          :key="item.id"
          type="button"
          class="press t-label flex min-h-11 items-center gap-2 border-2 border-line px-4 shadow-hard aria-pressed:border-primary aria-pressed:bg-raised aria-pressed:text-link"
          :aria-pressed="segment === item.id"
          @click="segment = item.id"
        >
          <BaseIcon :name="item.icon" :size="17" /> {{ item.label }}
          <span class="border border-line bg-highest px-1.5">{{ pad2(item.count) }}</span>
        </button>
      </div>

      <div
        class="flex flex-wrap items-center gap-2 border-t-2 border-line bg-well px-5 py-3 sm:px-6"
        role="group"
        aria-label="Status filter"
      >
        <span class="t-micro mr-1 flex items-center gap-1 text-muted"
          ><BaseIcon name="filter_alt" :size="15" /> Status</span
        >
        <button
          v-for="stage in LEAD_STAGES"
          :key="stage.id"
          type="button"
          class="t-micro flex min-h-8 items-center gap-1.5 border-2 px-2.5 aria-pressed:bg-highest aria-pressed:shadow-hard"
          :class="STAGE_TEXT[stage.tone]"
          :aria-pressed="status === stage.id"
          @click="status = status === stage.id ? '' : stage.id"
        >
          <span class="size-2 bg-current" aria-hidden="true" /> {{ stage.label }}
          <span class="bg-raised px-1 text-ink">{{ pad2(store.counts[stage.id]) }}</span>
        </button>
        <button
          v-if="hasFilters"
          type="button"
          class="t-micro min-h-8 px-2 text-link underline"
          @click="reset"
        >
          Reset filters
        </button>
      </div>

      <div class="grid gap-3 border-t-2 border-line p-4 sm:grid-cols-2 sm:px-6 lg:grid-cols-12">
        <BaseField
          v-model="search"
          class="sm:col-span-2 lg:col-span-5"
          label="Search leads"
          hide-label
          icon="search"
          type="search"
          placeholder="Search by business, contact or need…"
        />
        <BaseField
          v-model="category"
          class="lg:col-span-2"
          label="Category"
          hide-label
          as="select"
          :options="[{ value: '', label: 'All categories' }, ...CATEGORIES]"
        />
        <BaseField
          v-model="city"
          class="lg:col-span-2"
          label="City"
          hide-label
          as="select"
          :options="[{ value: '', label: 'All cities' }, ...CITIES]"
        />
        <SegmentedControl
          v-model="view"
          class="sm:col-span-2 lg:col-span-3"
          label="View"
          block
          :options="[
            { value: 'table', label: 'Table', icon: 'table_rows' },
            { value: 'board', label: 'Board', icon: 'view_kanban' },
          ]"
        />
      </div>
    </section>

    <EmptyState
      v-if="store.status === 'error' && !store.leads.length"
      icon="cloud_off"
      eyebrow="Not loaded"
      title="Your leads could not be loaded"
      message="Check your connection and try again."
    >
      <BaseButton variant="primary" @click="store.load()">Try again</BaseButton>
    </EmptyState>


    <EmptyState
      v-else-if="!store.leads.length"
      icon="receipt_long"
      title="No leads in your register yet"
      message="Save a business to keep contact details, follow-up dates and private notes in one place."
    >
      <BaseButton variant="primary" icon="add" :to="{ name: 'lead-new' }"
        >Add first lead</BaseButton
      >
      <BaseButton :to="{ name: 'browse' }">Browse directory</BaseButton>
    </EmptyState>

    <EmptyState
      v-else-if="!filtered.length"
      icon="filter_alt_off"
      title="No matching records"
      message="Try a different search or clear the filters."
    >
      <BaseButton variant="primary" @click="reset">Reset filters</BaseButton>
    </EmptyState>

    <!-- Table, with the selected lead beside it on wide screens -->
    <div v-else-if="view === 'table'" class="grid items-start gap-5 xl:grid-cols-12">
      <div
        class="card min-w-0 overflow-x-auto xl:col-span-8"
        tabindex="0"
        role="region"
        aria-label="Lead table"
      >
        <table class="w-full border-collapse text-left">
          <thead class="bg-raised">
            <tr class="t-micro border-b-2 border-line text-muted">
              <th class="px-3 py-3" scope="col">Idx</th>
              <th class="px-3 py-3" scope="col">Business &amp; contact</th>
              <th class="hidden px-3 py-3 2xl:table-cell" scope="col">Category</th>
              <th class="hidden px-3 py-3 md:table-cell" scope="col">Location</th>
              <th class="hidden px-3 py-3 lg:table-cell" scope="col">Service need</th>
              <th class="px-3 py-3" scope="col">Status</th>
              <th class="hidden px-3 py-3 sm:table-cell" scope="col">Follow-up</th>
              <th class="px-3 py-3 text-right" scope="col">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="lead in filtered"
              :key="lead.id"
              class="border-b-2 border-line last:border-b-0 hover:bg-raised xl:cursor-pointer"
              :class="selected?.id === lead.id && 'xl:bg-raised xl:shadow-[inset_4px_0_0_var(--primary)]'"
              @click="toggleSelected(lead.id)"
            >
              <td class="t-micro px-3 py-4 text-link">#{{ lead.code.slice(3) }}</td>
              <td class="px-3 py-4">
                <span class="t-h3">{{ lead.name }}</span>
                <BaseIcon
                  v-if="lead.status === 'won'"
                  name="verified"
                  :size="16"
                  class="ml-1 align-middle text-success"
                  label="Client"
                />
                <p class="text-xs text-muted">
                  {{ lead.contact || 'No contact yet'
                  }}<template v-if="lead.value"> · {{ formatINR(lead.value) }}</template>
                </p>
              </td>
              <td class="t-micro hidden px-3 py-4 text-muted 2xl:table-cell">
                {{ lead.category }}
              </td>
              <td class="t-micro hidden px-3 py-4 md:table-cell">
                <span class="flex items-center gap-1"
                  ><BaseIcon name="location_on" :size="15" class="text-accent-ink" />
                  {{ lead.city }}</span
                >
              </td>
              <td class="hidden px-3 py-4 lg:table-cell">
                <BaseChip v-if="lead.needs[0]" tone="primary">{{ lead.needs[0] }}</BaseChip>
                <span v-else class="text-subtle">—</span>
              </td>
              <td class="px-3 py-4"><StatusChip :status="lead.status" /></td>
              <td class="t-micro hidden px-3 py-4 sm:table-cell" :class="followUpColor(lead)">
                {{ lead.followUp ? formatDate(lead.followUp) : '—' }}
              </td>
              <td class="px-3 py-4 text-right">
                <RouterLink
                  :to="{ name: 'lead', params: { id: lead.id } }"
                  class="inline-flex size-9 items-center justify-center border-2 border-line hover:bg-highest"
                  :aria-label="`Open case file of ${lead.name}`"
                  title="Open case file"
                  @click.stop
                >
                  <BaseIcon name="folder_open" :size="17" />
                </RouterLink>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- As tall as the screen under the header (3.25rem), with the same gap above and below. -->
      <aside
        class="card hidden h-[calc((100dvh-3.25rem)/var(--page-zoom,1)-2.5rem)] flex-col xl:sticky xl:top-[calc(3.25rem/var(--page-zoom,1)+1.25rem)] xl:col-span-4 xl:flex"
        aria-label="Selected lead"
      >
        <div v-if="!selected" class="flex flex-1 flex-col items-center justify-center gap-3 p-8 text-center">
          <span class="flex size-14 items-center justify-center border-2 border-line bg-raised text-link">
            <BaseIcon name="folder_open" :size="28" />
          </span>
          <h2 class="t-h2">No record selected</h2>
          <p class="max-w-xs text-sm text-muted">
            Choose a lead from the table to see its contact details, follow-up and notes here.
          </p>
        </div>
        <template v-else>
          <div class="flex items-start justify-between gap-3 border-b-2 border-line bg-raised px-3 py-2.5">
            <div class="min-w-0">
              <p class="t-micro text-link">Dossier {{ selected.code }}</p>
              <h2 class="t-h2 mt-0.5">{{ selected.name }}</h2>
            </div>
            <StatusChip :status="selected.status" />
          </div>
          <div class="flex min-h-0 flex-1 flex-col gap-2 p-3">
            <div class="grid shrink-0 grid-cols-2 gap-2">
              <div class="border-2 border-line bg-well px-3 py-1.5">
                <p class="t-micro text-muted">Location</p>
                <p class="t-h3 flex items-center gap-1">
                  <BaseIcon name="pin_drop" :size="17" class="text-accent-ink" /> {{ selected.city }}
                </p>
              </div>
              <div class="border-2 border-line bg-well px-3 py-1.5">
                <p class="t-micro text-accent-ink">Next follow-up</p>
                <p class="t-h3 text-accent-ink">{{ relativeDay(selected.followUp) }}</p>
              </div>
            </div>
            <dl class="flex shrink-0 flex-col gap-1.5">
              <div class="flex flex-wrap items-center justify-between gap-2 bg-raised px-3 py-1.5">
                <dt class="t-micro text-muted">Key contact</dt>
                <dd class="t-label">
                  {{ selected.contact || 'Not recorded'
                  }}<template v-if="selected.role"> ({{ selected.role }})</template>
                </dd>
              </div>
              <div class="flex flex-wrap items-center justify-between gap-2 bg-raised px-3 py-1.5">
                <dt class="t-micro text-muted">Phone</dt>
                <dd>
                  <a
                    v-if="selected.phone"
                    :href="telHref(selected.phone)"
                    class="t-label flex items-center gap-1 text-link"
                    ><BaseIcon name="call" :size="15" /> {{ selected.phone }}</a
                  >
                  <span v-else class="t-label">Not recorded</span>
                </dd>
              </div>
              <div class="flex flex-wrap items-center justify-between gap-2 bg-raised px-3 py-1.5">
                <dt class="t-micro text-muted">Primary need</dt>
                <dd>
                  <BaseChip tone="primary">{{ selected.needs[0] ?? 'Not set' }}</BaseChip>
                </dd>
              </div>
            </dl>
            <div class="min-h-0 flex-1 overflow-hidden border-2 border-line bg-well px-3 py-2">
              <p class="t-micro flex flex-wrap items-center justify-between gap-2 text-accent-ink">
                <span class="flex items-center gap-1"
                  ><BaseIcon name="edit_note" :size="15" /> Private note</span
                >
                <span class="text-subtle">Updated {{ formatDateTime(selected.updatedAt) }}</span>
              </p>
              <p class="mt-1 line-clamp-2 text-sm">{{ note(selected) }}</p>
            </div>
            <div class="flex shrink-0 items-center justify-between gap-3 bg-plinth px-3 py-2 text-plinth-ink">
              <p>
                <span class="t-micro block text-plinth-muted">Estimated value</span>
                <span class="t-h2">{{ formatINR(selected.value) }}</span>
              </p>
              <span class="t-micro bg-plinth-accent px-2 py-1 text-[#231b00]">{{
                selected.category
              }}</span>
            </div>
            <div class="grid shrink-0 grid-cols-2 gap-2">
              <BaseButton
                variant="primary"
                size="sm"
                icon="folder_open"
                :to="{ name: 'lead', params: { id: selected.id } }"
                >Open case file</BaseButton
              >
              <BaseButton size="sm" icon="edit" :to="{ name: 'lead-edit', params: { id: selected.id } }"
                >Edit lead</BaseButton
              >
            </div>
            <BaseButton
              class="shrink-0"
              variant="ghost"
              size="sm"
              icon="schedule_send"
              :disabled="CLOSED_STAGES.includes(selected.status)"
              @click="scheduling = true"
            >
              Schedule follow-up
            </BaseButton>
          </div>
        </template>
      </aside>
    </div>

    <!-- Board -->
    <section v-else class="card">
      <div class="card-head">
        <h2 class="t-label">Lead status pipeline</h2>
        <span class="t-micro text-muted">{{ LEAD_STAGES.length }} stages</span>
      </div>
      <!-- Tall enough for three cards (9rem each) in a column; with more, the whole board scrolls. -->
      <div
        class="scroll-area mt-3 max-h-[32.25rem] overflow-auto"
        tabindex="0"
        role="region"
        aria-label="Lead board"
      >
        <div class="grid min-w-[70rem] grid-cols-7 gap-3 px-3 pb-3">
          <div
            v-for="column in columns"
            :key="column.id"
            class="flex min-w-0 flex-col border-2 border-line bg-well"
          >
            <h3
              class="t-micro sticky top-0 flex h-9 shrink-0 items-center justify-between gap-2 border-b-2 bg-raised px-2"
              :class="STAGE_TEXT[column.tone]"
            >
              <span>{{ column.label }}</span>
              <span class="text-ink">{{ pad2(column.items.length) }}</span>
            </h3>
            <ul class="flex min-h-40 flex-1 flex-col gap-2 p-2">
              <li
                v-for="lead in column.items"
                :key="lead.id"
                class="flex h-36 shrink-0 flex-col border-2 border-line bg-surface p-2"
              >
                <RouterLink
                  :to="{ name: 'lead', params: { id: lead.id } }"
                  class="t-label line-clamp-2 shrink-0 hover:text-link"
                >
                  {{ lead.name }}
                </RouterLink>
                <p class="truncate text-xs text-muted" :title="`${lead.city} · ${lead.category}`">
                  {{ lead.city }} · {{ lead.category }}
                </p>
                <p
                  class="t-micro mt-1"
                  :class="
                    lead.followUp && lead.followUp < today ? 'text-danger' : 'text-accent-ink'
                  "
                >
                  {{
                    lead.followUp ? `Next: ${relativeDay(lead.followUp)}` : formatINR(lead.value)
                  }}
                </p>
                <label class="sr-only" :for="`move-${lead.id}`">Status of {{ lead.name }}</label>
                <select
                  :id="`move-${lead.id}`"
                  class="control t-micro mt-auto min-h-8! py-1!"
                  :value="lead.status"
                  @change="move(lead, $event)"
                >
                  <option v-for="stage in LEAD_STAGES" :key="stage.id" :value="stage.id">
                    {{ stage.label }}
                  </option>
                </select>
              </li>
              <li v-if="!column.items.length" class="t-micro m-auto text-subtle">Empty</li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <FollowUpDialog v-model:open="scheduling" :lead-id="selected?.id" />
  </div>
</template>
