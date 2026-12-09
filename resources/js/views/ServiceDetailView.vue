<script setup>
// One service in full on a single screen: explanation, points, deliverable and hook on
// the left, the pitch message on the right. Controls: copy the pitch, edit and delete the
// service. The service is read from and changed on the server (stores/services.js).
import { computed, ref } from 'vue'
import { RouterLink, useRouter } from 'vue-router'

import BackLink from '@/components/ui/BackLink.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseChip from '@/components/ui/BaseChip.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import ConfirmDialog from '@/components/ui/ConfirmDialog.vue'
import PageStrip from '@/components/ui/PageStrip.vue'
import { useClipboard } from '@/composables/useClipboard'
import { useToast } from '@/composables/useToast'
import { useServicesStore } from '@/stores/services'
import { pad2, plural } from '@/utils/format'

const props = defineProps({ id: { type: String, required: true } })

const store = useServicesStore()
store.load() // the router has loaded it already; this keeps the copy count fresh
const router = useRouter()
const copy = useClipboard()
const toast = useToast()

const TAG_TONES = ['accent', 'success', 'neutral']

const entry = computed(() => store.byId(props.id))
const number = computed(() => pad2(store.indexOf(props.id) + 1))
const words = computed(() => entry.value.pitch.trim().split(/\s+/).length)

async function copyPitch() {
  if (!(await copy(entry.value.pitch, 'Pitch copied'))) return
  // The copy worked even if the count could not be saved.
  const result = await store.markUsed(entry.value.id)
  if (!result.ok) toast.error(`The copy was not counted: ${result.error}`)
}

const confirming = ref(false)
const deleting = ref(false)
async function confirmDelete() {
  deleting.value = true
  const result = await store.remove(entry.value.id)
  deleting.value = false
  if (!result.ok) return toast.error(result.error)
  confirming.value = false
  toast.success('Service deleted')
  router.replace({ name: 'services' })
}
</script>

<template>
  <!-- From a desktop width the page is exactly one screen tall (header and page strip included),
       so nothing scrolls: the pitch box scrolls inside itself if a pitch is ever very long. A
       short window simply lets the page grow. -->
  <div
    v-if="entry"
    class="shell flex flex-col gap-4 py-6 lg:min-h-[calc((100dvh-3.25rem)/var(--page-zoom,1))]"
  >
    <PageStrip>
      <BackLink :fallback="{ to: { name: 'services' }, label: 'Services' }" />
      <span aria-hidden="true">/</span><span class="text-success">Service {{ number }}</span>
    </PageStrip>

    <div class="grid gap-6 lg:min-h-0 lg:flex-1 lg:grid-cols-12">
      <article class="card flex flex-col lg:col-span-7">
        <div class="flex flex-col gap-3 p-5">
          <div class="flex flex-wrap items-center justify-between gap-3">
            <span class="font-display text-4xl leading-none font-bold text-primary">{{
              number
            }}</span>
            <p class="flex flex-wrap gap-1.5">
              <BaseChip
                v-for="(tag, index) in entry.tags.slice(0, TAG_TONES.length)"
                :key="tag"
                :tone="TAG_TONES[index]"
                >{{ tag }}</BaseChip
              >
            </p>
          </div>
          <h1 class="t-h1 break-words">{{ entry.title }}</h1>
          <p class="text-sm">{{ entry.description || entry.summary }}</p>
          <ul v-if="entry.points?.length" class="grid gap-x-6 gap-y-1 text-[13px] md:grid-cols-2">
            <li v-for="point in entry.points" :key="point" class="flex items-start gap-2">
              <span class="mt-1.5 size-2 shrink-0 bg-link" aria-hidden="true" />
              <span>{{ point }}</span>
            </li>
          </ul>
        </div>

        <div class="border-t-2 border-line p-5">
          <h2 class="t-micro flex items-center gap-1.5 text-success">
            <BaseIcon name="terminal" :size="15" /> What you deliver
          </h2>
          <p class="mt-1.5 text-[13px]">{{ entry.solution || entry.summary }}</p>
        </div>

        <p class="border-t-2 border-line bg-well px-5 py-3 text-[13px] text-muted">
          &gt; Hook: “{{ entry.hook || entry.summary }}”
        </p>

        <div
          class="mt-auto flex flex-wrap items-center justify-between gap-3 border-t-2 border-line px-5 py-2"
        >
          <span class="flex flex-wrap gap-3">
            <BaseButton
              size="sm"
              icon="tune"
              :to="{ name: 'service-edit', params: { id: entry.id } }"
              >Edit service</BaseButton
            >
            <BaseButton size="sm" icon="preview">Preview</BaseButton>
          </span>
          <button
            type="button"
            class="t-label px-2 py-2 text-danger hover:underline"
            @click="confirming = true"
          >
            Delete service
          </button>
        </div>
      </article>

      <aside
        class="flex flex-col border-2 border-line bg-plinth text-plinth-ink shadow-card lg:col-span-5"
        aria-label="Pitch"
      >
        <div
          class="flex items-center justify-between border-b-2 border-line bg-plinth-deep px-5 py-3"
        >
          <h2 class="t-label">Pitch message</h2>
          <span class="size-2.5 bg-plinth-accent" aria-hidden="true" />
        </div>
        <dl class="grid grid-cols-3 gap-3 border-b border-white/25 px-5 py-3">
          <div>
            <dt class="t-micro text-plinth-muted">Words</dt>
            <dd class="t-h3">{{ words }}</dd>
          </div>
          <div>
            <dt class="t-micro text-plinth-muted">Characters</dt>
            <dd class="t-h3">{{ entry.pitch.length }}</dd>
          </div>
          <div>
            <dt class="t-micro text-plinth-muted">Copied</dt>
            <dd class="t-h3">{{ plural(entry.uses ?? 0, 'time') }}</dd>
          </div>
        </dl>
        <div class="flex min-h-0 flex-1 flex-col gap-4 p-5">
          <p
            class="min-h-40 flex-1 overflow-y-auto border-2 border-white/30 bg-plinth-deep p-4 text-sm whitespace-pre-line"
            tabindex="0"
          >
            {{ entry.pitch }}
          </p>
          <BaseButton variant="accent" icon="content_copy" block @click="copyPitch"
            >Copy pitch</BaseButton
          >
        </div>
      </aside>
    </div>

    <ConfirmDialog
      :open="confirming"
      :title="`Delete “${entry.title}”?`"
      message="This service is removed for good."
      :busy="deleting"
      @confirm="confirmDelete"
      @cancel="confirming = false"
    />
  </div>
</template>
