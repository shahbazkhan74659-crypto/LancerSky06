<script setup>
import { computed, nextTick, ref } from 'vue'

import MapPlaceholder from '@/components/browse/MapPlaceholder.vue'
import StatusChip from '@/components/leads/StatusChip.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseChip from '@/components/ui/BaseChip.vue'
import BaseField from '@/components/ui/BaseField.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import PageLink from '@/components/ui/PageLink.vue'
import SegmentedControl from '@/components/ui/SegmentedControl.vue'
import { pad2 } from '@/utils/format'

// Browse has no backend yet (it waits for a Google Maps billing account), so there is no data:
// the page shows honest empty states. When the businesses endpoint exists, fill these lists
// from it (the three dropdown lists should come from the real data too). The map is a
// placeholder until one is connected.
const directory = []
const savedLeads = []
const NEEDS = []
const CATEGORIES = []
const CITIES = []
const findSaved = (id) => savedLeads.find((lead) => lead.directoryId === id)
const hasData = directory.length > 0

const search = ref('')
const category = ref('')
const city = ref('')
const need = ref('')
const view = ref('map')
const selectedId = ref('') // nothing is selected until a row or pin is chosen
const map = ref(null)
const listEl = ref(null)

const results = computed(() => {
  const term = search.value.trim().toLowerCase()
  const list = directory.filter(
    (entry) =>
      (!category.value || entry.category === category.value) &&
      (!city.value || entry.city === city.value) &&
      (!need.value || entry.needs.includes(need.value)) &&
      (!term || `${entry.name} ${entry.area} ${entry.city}`.toLowerCase().includes(term)),
  )
  return list.map((entry, index) => ({ ...entry, number: index + 1 }))
})
const selected = computed(() => results.value.find((entry) => entry.id === selectedId.value))
const saved = computed(() => selected.value && findSaved(selected.value.id))

function select(id) {
  selectedId.value = id
  // Keep the chosen row visible in the list, which scrolls on its own.
  nextTick(() =>
    listEl.value?.querySelector(`[data-id="${id}"]`)?.scrollIntoView({ block: 'nearest' }),
  )
}

function showOnMap(id) {
  select(id)
  view.value = 'map'
}

function reset() {
  search.value = ''
  category.value = ''
  city.value = ''
  need.value = ''
  map.value?.reset()
}

const DOT = [
  'text-link',
  'text-accent-ink',
  'text-link',
  'text-success',
  'text-success',
  'text-link',
]
</script>

<template>
  <div class="shell flex flex-col py-6">
    <!-- From 1024px the card is one screen tall (the header is 3.25rem, the padding 3rem; both
         zoomed, so the screen height is divided by the page scale). The left list scrolls
         inside itself and the map side never scrolls. Below that the columns stack. -->
    <div
      class="card grid lg:h-[calc((100dvh-3.25rem)/var(--page-zoom,1)-3rem)] lg:min-h-[32rem] lg:grid-cols-12 lg:grid-rows-[minmax(0,1fr)] lg:overflow-hidden"
    >
      <!-- Left: heading, filters and the results list (scrolls on its own) -->
      <div class="flex min-h-0 min-w-0 flex-col border-line lg:col-span-4 lg:border-r-2">
        <!-- Same 4rem height as the toolbar on the right, so the two headers line up. -->
        <div
          class="flex shrink-0 items-center border-b-2 border-line bg-raised px-4 py-3 lg:h-16 lg:py-0"
        >
          <h1 class="t-h2 flex flex-wrap items-center gap-2 lg:flex-nowrap lg:whitespace-nowrap">
            <span class="t-label bg-accent px-2 py-1 text-on-accent">Map</span>
            Browse: the map desk
          </h1>
        </div>

        <!-- Search and the Observed need dropdown share one row. -->
        <div class="grid shrink-0 grid-cols-5 gap-3 border-b-2 border-line p-4">
          <BaseField
            v-model="search"
            class="col-span-3"
            label="Search"
            icon="search"
            type="search"
            placeholder="Business, area or town…"
          />
          <BaseField
            v-model="need"
            class="col-span-2"
            label="Observed need"
            as="select"
            :disabled="!NEEDS.length"
            :options="[{ value: '', label: NEEDS.length ? 'All needs' : 'No needs yet' }, ...NEEDS]"
          />
        </div>

        <p class="sr-only" role="status">{{ results.length }} businesses found</p>
        <ul v-if="results.length" ref="listEl" class="scroll-area min-h-0 flex-1">
          <li
            v-for="entry in results"
            :key="entry.id"
            :data-id="entry.id"
            class="border-b-2 border-line"
            :class="selectedId === entry.id && 'bg-raised'"
          >
            <button
              type="button"
              class="flex w-full items-start gap-3 p-4 text-left hover:bg-raised"
              :aria-pressed="selectedId === entry.id"
              @click="select(entry.id)"
            >
              <span class="t-h2" :class="DOT[(entry.number - 1) % DOT.length]">{{
                pad2(entry.number)
              }}</span>
              <span class="min-w-0 flex-1">
                <span class="t-h3 block uppercase">{{ entry.name }}</span>
                <span class="block text-[13px] text-muted"
                  >{{ entry.area }} · {{ entry.category }}</span
                >
                <span class="mt-2 flex flex-wrap gap-1.5">
                  <BaseChip
                    v-for="(item, index) in entry.needs"
                    :key="item"
                    :tone="index === 0 ? 'accent' : 'neutral'"
                    :solid="index === 0"
                    >{{ item }}</BaseChip
                  >
                  <BaseChip v-if="findSaved(entry.id)" tone="success" icon="bookmark_added"
                    >Saved</BaseChip
                  >
                </span>
              </span>
              <span class="flex size-9 shrink-0 items-center justify-center border-2 border-line"
                ><BaseIcon name="location_searching" :size="18"
              /></span>
            </button>
          </li>
        </ul>
        <div
          v-else-if="!hasData"
          class="flex min-h-0 flex-1 flex-col items-center gap-3 p-8 text-center"
        >
          <BaseIcon name="storefront" :size="36" class="text-link" />
          <h2 class="t-h3 uppercase">No businesses yet</h2>
          <p class="text-sm text-muted">
            There is no data to show. Browse is not connected to any business list yet.
          </p>
        </div>
        <div v-else class="flex min-h-0 flex-1 flex-col items-center gap-3 p-8 text-center">
          <BaseIcon name="filter_alt_off" :size="36" class="text-link" />
          <h2 class="t-h3 uppercase">No results match</h2>
          <p class="text-sm text-muted">No listed business matches these filters.</p>
          <BaseButton variant="primary" @click="reset">Reset filters</BaseButton>
        </div>
      </div>

      <!-- Right: the map (never scrolls); on small screens it comes first -->
      <div class="flex min-h-0 min-w-0 flex-col max-lg:order-first max-lg:border-b-2 lg:col-span-8">
        <div
          class="flex shrink-0 flex-wrap items-center justify-between gap-3 border-b-2 border-line p-3 lg:h-16 lg:flex-nowrap lg:py-0"
        >
          <SegmentedControl
            v-model="view"
            label="View"
            :options="[
              { value: 'map', label: 'Map view', icon: 'map' },
              { value: 'list', label: 'Dense list', icon: 'table_rows' },
            ]"
          />
          <p
            v-if="selected"
            class="t-data hidden items-center gap-2 border-2 border-line px-3 py-1 md:flex"
          >
            <span class="size-2.5 bg-success" aria-hidden="true" />
            {{ selected.lat.toFixed(4) }}° N, {{ selected.lng.toFixed(4) }}° E
          </p>
          <div v-if="view === 'map'" class="flex gap-2">
            <button
              type="button"
              class="flex size-10 items-center justify-center border-2 border-line hover:bg-raised"
              aria-label="Zoom in"
              @click="map?.zoomIn()"
            >
              <BaseIcon name="add" />
            </button>
            <button
              type="button"
              class="t-h2 flex size-10 items-center justify-center border-2 border-line hover:bg-raised"
              aria-label="Zoom out"
              @click="map?.zoomOut()"
            >
              −
            </button>
            <BaseButton size="sm" @click="map?.reset()">Reset</BaseButton>
          </div>
        </div>
        <!-- Sector and Town filter the businesses shown on the map and in both lists. -->
        <div
          class="flex shrink-0 flex-wrap items-center justify-between gap-x-4 gap-y-2 border-b-2 border-line px-3 py-2"
        >
          <ul class="t-micro flex flex-wrap gap-x-4 gap-y-1 text-muted">
            <li class="flex items-center gap-1.5">
              <span class="size-3 bg-[#5cc8ff]" aria-hidden="true" /> Hospitality &amp; tourism
            </li>
            <li class="flex items-center gap-1.5">
              <span class="size-3 bg-[#efc52b]" aria-hidden="true" /> Retail &amp; services
            </li>
            <li class="flex items-center gap-1.5">
              <span class="size-3 bg-[#6ff0b7]" aria-hidden="true" /> Industry &amp; logistics
            </li>
          </ul>
          <div class="t-micro flex flex-wrap items-center gap-x-4 gap-y-2 text-muted">
            <label class="flex items-center gap-2">
              Sector
              <select
                v-model="category"
                :disabled="!CATEGORIES.length"
                class="control t-micro min-h-8! w-auto! py-1!"
              >
                <option value="">{{ CATEGORIES.length ? 'All sectors' : 'No sectors yet' }}</option>
                <option v-for="item in CATEGORIES" :key="item" :value="item">{{ item }}</option>
              </select>
            </label>
            <label class="flex items-center gap-2">
              Town
              <select
                v-model="city"
                :disabled="!CITIES.length"
                class="control t-micro min-h-8! w-auto! py-1!"
              >
                <option value="">{{ CITIES.length ? 'All towns' : 'No towns yet' }}</option>
                <option v-for="item in CITIES" :key="item" :value="item">{{ item }}</option>
              </select>
            </label>
          </div>
        </div>

        <div class="relative flex min-h-0 flex-1 flex-col sm:min-h-[30rem] lg:min-h-0">
          <div v-if="view === 'map'" class="h-80 sm:absolute sm:inset-0 sm:h-auto">
            <MapPlaceholder
              ref="map"
              :points="results"
              :selected="selectedId"
              label="Map of local businesses"
              @select="select"
            />
          </div>
          <div
            v-else
            class="scroll-area overflow-x-auto sm:absolute sm:inset-0"
            tabindex="0"
            role="region"
            aria-label="Business list"
          >
            <table class="w-full text-left text-sm">
              <thead class="t-micro bg-raised text-muted">
                <tr class="border-b-2 border-line">
                  <th class="p-3">#</th>
                  <th class="p-3">Business</th>
                  <th class="p-3">Town</th>
                  <th class="p-3">Observed need</th>
                  <th class="p-3">Register</th>
                </tr>
              </thead>
              <tbody>
                <tr v-if="!results.length">
                  <td colspan="5" class="p-6 text-center text-muted">
                    {{
                      hasData
                        ? 'No listed business matches these filters.'
                        : 'No businesses yet. There is no data to show.'
                    }}
                  </td>
                </tr>
                <tr v-for="entry in results" :key="entry.id" class="border-b-2 border-line">
                  <td class="t-micro p-3 text-link">{{ pad2(entry.number) }}</td>
                  <td class="p-3">
                    <button
                      type="button"
                      class="t-label text-left hover:text-link"
                      @click="showOnMap(entry.id)"
                    >
                      {{ entry.name }}</button><span class="block text-xs text-muted">{{
                      entry.category
                    }}</span>
                  </td>
                  <td class="p-3">{{ entry.city }}</td>
                  <td class="p-3 text-muted">{{ entry.need }}</td>
                  <td class="p-3">
                    <!-- No lead pages yet, so both are inert (PageLink without `to`). -->
                    <PageLink class="t-micro text-link underline">{{
                      findSaved(entry.id) ? 'Open' : 'Add'
                    }}</PageLink>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <section
            v-if="view === 'map' && selected"
            class="z-10 m-3 mt-auto w-auto max-w-72 border-2 border-line bg-surface p-3 shadow-modal sm:absolute sm:bottom-4 sm:left-3 sm:m-0 sm:w-full"
            aria-label="Selected business"
          >
            <div class="flex items-center justify-between gap-2 border-b-2 border-line pb-2">
              <p class="flex items-center gap-2">
                <BaseChip tone="primary" solid>Pin #{{ pad2(selected.number) }}</BaseChip
                ><span class="t-micro text-success">Directory listing</span>
              </p>
              <button
                type="button"
                class="flex size-7 items-center justify-center border-2 border-line"
                aria-label="Close panel"
                @click="selectedId = ''"
              >
                <BaseIcon name="close" :size="16" />
              </button>
            </div>
            <h2 class="t-h3 mt-2 uppercase">{{ selected.name }}</h2>
            <p class="text-xs text-muted">
              {{ selected.category }} · {{ selected.area }}, {{ selected.city }}
            </p>
            <div class="mt-2 border-2 border-line bg-raised px-2 py-1.5">
              <p class="t-micro text-accent-ink">Observed opportunity</p>
              <p class="text-[13px] font-semibold">{{ selected.need }}</p>
            </div>
            <div v-if="saved" class="mt-2 flex flex-wrap items-center justify-between gap-2">
              <StatusChip :status="saved.status" />
              <BaseButton variant="primary" size="sm" icon="folder_open"
                >Open case file</BaseButton
              >
            </div>
            <BaseButton v-else class="mt-2" variant="primary" size="sm" icon="person_add" block
              >Add to my leads</BaseButton
            >
          </section>
        </div>
      </div>
    </div>
  </div>
</template>
