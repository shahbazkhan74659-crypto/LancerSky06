<script setup>
// The case file of one lead (/leads/<id>): who they are, what they need, how to reach them, the
// next follow-up, private notes and a timeline. Read from and saved on the server
// (stores/leads.js); the timeline is written by the server.
import { computed, ref } from 'vue'
import { useRouter } from 'vue-router'

import FollowUpDialog from '@/components/leads/FollowUpDialog.vue'
import StatusChip from '@/components/leads/StatusChip.vue'
import BackLink from '@/components/ui/BackLink.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseChip from '@/components/ui/BaseChip.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import ConfirmDialog from '@/components/ui/ConfirmDialog.vue'
import PageStrip from '@/components/ui/PageStrip.vue'
import SectionHead from '@/components/ui/SectionHead.vue'
import { useClipboard } from '@/composables/useClipboard'
import { useToast } from '@/composables/useToast'
import { LEAD_STAGES, TERRITORY } from '@/data/constants'
import { useLeadsStore } from '@/stores/leads'
import { useProfileStore } from '@/stores/profile'
import { daysBetween, formatDate, formatDateTime, relativeDay, toISODate } from '@/utils/dates'
import { formatINR, pad2, telHref, whatsappHref } from '@/utils/format'

const props = defineProps({ id: { type: String, required: true } })

const store = useLeadsStore()
const profileStore = useProfileStore()
const router = useRouter()
const copy = useClipboard()
const toast = useToast()

// The router has checked that the id exists; it is gone only for a moment after Delete.
const lead = computed(() => store.byId(props.id))

// A first message to copy, or to open in WhatsApp, written from the lead and the profile.
const template = computed(() => {
  const { contact, needs, name, city } = lead.value
  const me = profileStore.profile
  const greeting = contact ? `Namaste ${contact.split(' ')[0]} ji!` : 'Namaste!'
  const who = me?.name ? `I am ${me.name.split(' ')[0]}, a freelancer` : 'I am a freelancer'
  const where = me?.city ? ` in ${me.city}` : ''
  const need = needs.length ? needs.join(', ').toLowerCase() : 'your online presence'
  return `${greeting} ${who}${where}. I noticed ${name} in ${city} could use help with: ${need}. Can I drop by for 5 minutes to show you a sample?`
})

const contacts = computed(() => {
  const { phone, whatsapp, email, website } = lead.value
  // Only http(s) addresses become links.
  const web = /^https?:\/\//i.test(website) ? website : ''
  return [
    { tag: 'Call', icon: 'call', label: 'Phone', value: phone, href: phone && telHref(phone), color: 'text-link' },
    {
      tag: 'WhatsApp',
      icon: 'chat',
      label: 'WhatsApp',
      value: whatsapp,
      href: whatsapp && whatsappHref(whatsapp, template.value),
      color: 'text-success',
      external: true,
    },
    { tag: 'Email', icon: 'mail', label: 'Email', value: email, href: email && `mailto:${email}`, color: 'text-accent-ink' },
    { tag: 'Website', icon: 'language', label: 'Website', value: web, href: web, color: 'text-link', external: true },
  ]
})

const hasAssessment = computed(
  () => lead.value.persona || lead.value.scope || lead.value.score != null,
)
const timeline = computed(() => lead.value.activity.slice(0, 8))
const lastFollowUp = computed(() =>
  lead.value.activity.find((entry) => entry.type === 'followup-done'),
)
const overdue = computed(() => daysBetween(toISODate(), lead.value.followUp) < 0)

// True while a change is on its way to the server, so a second click does not repeat it.
const busy = ref(false)
async function change(request, message) {
  if (busy.value) return false
  busy.value = true
  const result = await request()
  busy.value = false
  if (result.ok) toast.success(message)
  else toast.error(result.fieldErrors?.body ?? result.error)
  return result.ok
}

const note = ref('')
async function addNote() {
  if (!note.value.trim()) return
  if (await change(() => store.addNote(props.id, note.value), 'Note added')) note.value = ''
}

function setStatus(status) {
  if (status === lead.value.status) return
  change(() => store.setStatus(props.id, status), 'Status updated')
}

const scheduling = ref(false)
const complete = () => change(() => store.completeFollowUp(props.id), 'Follow-up marked done')

const deleting = ref(false)
async function remove() {
  if (!(await change(() => store.remove(props.id), 'Lead deleted'))) return
  deleting.value = false
  router.replace({ name: 'leads' })
}
</script>

<template>
  <div v-if="lead" class="shell flex flex-col gap-6 py-6">
    <PageStrip>
      <BackLink :fallback="{ to: { name: 'leads' }, label: 'Clients' }" />
      <span aria-hidden="true">/</span><span>Dossier {{ lead.code }}</span>
      <span aria-hidden="true">/</span><span class="text-accent-ink">{{ lead.city }}</span>
      <template #end>
        <span class="flex items-center gap-1.5"
          ><span class="size-2 bg-success" aria-hidden="true" />
          {{ lead.status === 'won' ? 'Client' : 'Prospect' }}</span
        >
        <span>Updated {{ formatDate(lead.updatedAt) }}</span>
      </template>
    </PageStrip>

    <section class="card p-5 sm:p-6">
      <div class="flex flex-wrap items-start justify-between gap-5">
        <div class="min-w-0 flex-1 basis-80">
          <div class="flex flex-wrap gap-2">
            <BaseChip>Case file: {{ lead.code }}</BaseChip>
            <StatusChip :status="lead.status" />
            <BaseChip v-if="lead.priority" tone="accent">High priority</BaseChip>
          </div>
          <h1 class="t-display mt-3">{{ lead.name }}</h1>
          <p class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm">
            <span class="flex items-center gap-1.5"
              ><BaseIcon name="storefront" :size="17" class="text-link" /> {{ lead.category }}</span
            >
            <span class="flex items-center gap-1.5"
              ><BaseIcon name="location_on" :size="17" class="text-accent-ink" />
              {{ lead.address || lead.city }}, {{ TERRITORY }}</span
            >
            <span class="text-success">Added {{ formatDate(lead.createdAt) }}</span>
          </p>
        </div>
        <div class="flex w-full flex-col gap-3 sm:w-auto sm:min-w-60">
          <div class="grid grid-cols-2 gap-3">
            <BaseButton size="sm" icon="edit_note" :to="{ name: 'lead-edit', params: { id } }"
              >Edit lead</BaseButton
            >
            <BaseButton variant="danger" size="sm" icon="delete" @click="deleting = true"
              >Delete lead</BaseButton
            >
          </div>
          <dl
            class="grid grid-cols-2 gap-x-6 gap-y-2 border-2 border-line bg-raised p-4 shadow-card"
          >
            <div>
              <dt class="t-micro text-muted">Contact</dt>
              <dd class="t-label">{{ lead.contact || '—' }}</dd>
            </div>
            <div>
              <dt class="t-micro text-muted">Est. value</dt>
              <dd class="t-label text-accent-ink">{{ formatINR(lead.value) }}</dd>
            </div>
          </dl>
        </div>
      </div>

      <div
        v-if="lead.needs.length"
        class="mt-5 flex flex-wrap items-center gap-2 border-t-2 border-line pt-4"
      >
        <span class="t-micro text-muted">Identified gaps:</span>
        <BaseChip v-for="need in lead.needs" :key="need" tone="primary">{{ need }}</BaseChip>
      </div>

      <fieldset class="mt-5">
        <legend class="t-micro mb-2 text-muted">Pipeline stage (select to change)</legend>
        <div class="grid grid-cols-2 gap-0.5 border-2 border-line bg-line sm:grid-cols-4 xl:grid-cols-7">
          <button
            v-for="(stage, index) in LEAD_STAGES"
            :key="stage.id"
            type="button"
            class="t-micro flex min-h-11 items-center justify-between gap-2 bg-surface px-3 text-left text-muted hover:bg-raised aria-pressed:bg-primary aria-pressed:text-on-primary"
            :aria-pressed="lead.status === stage.id"
            @click="setStatus(stage.id)"
          >
            <span>{{ pad2(index + 1) }} {{ stage.label }}</span>
            <BaseIcon
              :name="lead.status === stage.id ? 'radio_button_checked' : 'radio_button_unchecked'"
              :size="16"
            />
          </button>
        </div>
      </fieldset>
    </section>

    <div class="grid items-start gap-6 lg:grid-cols-12">
      <div class="flex min-w-0 flex-col gap-6 lg:col-span-8">
        <section class="card" aria-label="Address">
          <SectionHead icon="location_on" title="Address" />
          <p class="p-5 text-base break-words">
            {{ [lead.address, lead.city, TERRITORY].filter(Boolean).join(', ') }}
          </p>
        </section>

        <section class="card" aria-label="Need assessment">
          <SectionHead icon="assignment" title="Need assessment">
            <BaseButton size="sm" icon="edit" :to="{ name: 'lead-edit', params: { id } }"
              >Edit</BaseButton
            >
          </SectionHead>
          <div class="p-5">
            <p class="text-base">
              {{
                lead.description ||
                'No description yet. Edit the lead to record what the business needs.'
              }}
            </p>
            <div v-if="hasAssessment" class="mt-4 grid gap-3 border-t-2 border-line pt-4 md:grid-cols-3">
              <div class="border-2 border-line bg-well p-3">
                <p class="t-micro text-muted">Target customer</p>
                <p class="t-h3">{{ lead.persona || '—' }}</p>
                <p class="text-xs text-muted">{{ lead.personaNote }}</p>
              </div>
              <div class="border-2 border-line bg-well p-3">
                <p class="t-micro text-muted">Technical scope</p>
                <p class="t-h3 text-link">{{ lead.scope || '—' }}</p>
                <p class="text-xs text-muted">{{ lead.scopeNote }}</p>
              </div>
              <div class="border-2 border-line bg-well p-3">
                <p class="t-micro text-muted">Opportunity score</p>
                <p class="t-h3 text-success">
                  {{ lead.score != null ? `${lead.score} / 100` : '—' }}
                </p>
                <p class="text-xs text-muted">{{ lead.scoreNote }}</p>
              </div>
            </div>
          </div>
        </section>

        <section class="card" aria-label="Notes">
          <SectionHead icon="menu_book" title="Dated notes">
            <span class="t-micro text-muted">Private</span>
          </SectionHead>
          <div class="flex flex-col gap-3 p-4">
            <form class="flex flex-wrap gap-2" @submit.prevent="addNote">
              <label for="lead-note" class="sr-only">New note</label>
              <input
                id="lead-note"
                v-model="note"
                class="control min-w-0 flex-1 basis-60"
                maxlength="500"
                placeholder="Record a visit, call outcome or proposal detail…"
              />
              <BaseButton type="submit" variant="primary" icon="add" :disabled="!note.trim() || busy"
                >Add note</BaseButton
              >
            </form>
            <article
              v-for="(entry, index) in lead.notes"
              :key="entry.id"
              class="border-2 border-line bg-well p-4"
            >
              <div
                class="flex flex-wrap items-center justify-between gap-2 border-b border-rule pb-2"
              >
                <p class="flex flex-wrap items-center gap-2">
                  <BaseChip>Entry #{{ pad2(lead.notes.length - index) }}</BaseChip>
                  <span class="t-data">{{ formatDateTime(entry.at) }}</span>
                </p>
                <span class="t-micro text-success">{{ entry.kind }}</span>
              </div>
              <p class="mt-2 text-sm break-words whitespace-pre-line">{{ entry.text }}</p>
            </article>
            <p v-if="!lead.notes.length" class="text-sm text-muted">No notes yet.</p>
          </div>
        </section>

        <section class="card" aria-label="Activity">
          <SectionHead icon="history" title="Activity & status timeline" />
          <ol class="m-5 flex flex-col gap-3 border-l-2 border-line pl-5">
            <li
              v-for="(entry, index) in timeline"
              :key="entry.id"
              class="relative border-2 border-line bg-well p-3"
            >
              <span
                class="absolute top-3 -left-[29px] size-3"
                :class="index === 0 ? 'bg-primary' : 'bg-accent'"
                aria-hidden="true"
              />
              <p class="t-micro flex flex-wrap justify-between gap-2 text-muted">
                <span class="text-link">{{ entry.type.replace('-', ' ') }}</span>
                <span>{{ formatDateTime(entry.at) }}</span>
              </p>
              <p class="text-sm">{{ entry.text }}</p>
            </li>
          </ol>
        </section>
      </div>

      <aside class="flex min-w-0 flex-col gap-6 lg:col-span-4">
        <div class="bg-plinth p-5 text-plinth-ink shadow-card">
          <h2 class="t-label flex items-center gap-2 border-b border-white/30 pb-3 text-sm!">
            <BaseIcon name="security" class="text-plinth-accent" /> Contact notice
          </h2>
          <p class="mt-3 text-[13px] text-plinth-muted">
            All communication happens outside the app. LancerSky does not track your calls or chats.
          </p>
        </div>

        <div>
          <h2 class="t-micro mb-2 text-muted">Direct contact</h2>
          <div class="grid grid-cols-2 gap-3">
            <component
              :is="item.href ? 'a' : 'div'"
              v-for="item in contacts"
              :key="item.tag"
              :href="item.href || undefined"
              :target="item.href && item.external ? '_blank' : undefined"
              :rel="item.external ? 'noopener noreferrer' : undefined"
              class="flex min-h-32 min-w-0 flex-col justify-between border-2 border-line bg-surface p-3"
              :class="item.href ? 'press shadow-primary hover:bg-raised' : 'opacity-60'"
            >
              <span class="flex items-center justify-between" :class="item.color">
                <BaseIcon :name="item.icon" :size="22" />
                <span class="t-micro">[{{ item.tag }}]</span>
              </span>
              <span class="min-w-0">
                <span class="t-micro block">{{ item.label }}</span>
                <span
                  class="t-micro block truncate normal-case"
                  :class="item.href ? item.color : 'text-subtle'"
                  >{{ item.value || 'Not provided' }}</span
                >
              </span>
            </component>
          </div>
        </div>

        <section class="card p-4" aria-label="Next follow-up">
          <p
            class="t-micro flex items-center justify-between border-b-2 border-line pb-2 text-muted"
          >
            <span>Scheduled action</span>
            <BaseChip v-if="lead.followUp" :tone="overdue ? 'danger' : 'accent'" solid>{{
              relativeDay(lead.followUp)
            }}</BaseChip>
          </p>
          <div v-if="lead.followUp" class="mt-3 flex gap-4">
            <p
              class="flex flex-col items-center border-2 border-line bg-raised px-4 py-2 font-display"
            >
              <span class="text-3xl font-bold text-link">{{
                formatDate(lead.followUp, { day: '2-digit' })
              }}</span>
              <span class="t-micro text-muted">{{
                formatDate(lead.followUp, { month: 'short', year: 'numeric' })
              }}</span>
            </p>
            <div class="min-w-0">
              <p class="t-h3 uppercase">Follow-up</p>
              <p class="text-[13px] text-muted">{{ lead.followUpNote || 'No note added.' }}</p>
            </div>
          </div>
          <p v-else class="mt-3 text-sm text-muted">Nothing scheduled.</p>
          <div class="mt-3 flex flex-wrap gap-2">
            <BaseButton size="sm" icon="event" @click="scheduling = true">{{
              lead.followUp ? 'Reschedule' : 'Schedule'
            }}</BaseButton>
            <BaseButton v-if="lead.followUp" size="sm" icon="check" @click="complete"
              >Mark done</BaseButton
            >
          </div>
          <p class="t-micro mt-3 flex justify-between gap-2 border-t-2 border-line pt-2 text-muted">
            <span>Last follow-up</span>
            <span>{{ lastFollowUp ? formatDate(lastFollowUp.at) : 'None yet' }}</span>
          </p>
        </section>

        <section class="card" aria-label="Message template">
          <SectionHead icon="content_paste" title="Message template" />
          <div class="p-4">
            <p class="border-2 border-line bg-well p-3 text-[13px]">{{ template }}</p>
            <BaseButton
              class="mt-3"
              variant="primary"
              icon="file_copy"
              block
              @click="copy(template, 'Message copied')"
              >Copy template</BaseButton
            >
          </div>
        </section>
      </aside>
    </div>

    <FollowUpDialog v-model:open="scheduling" :lead-id="id" />
    <ConfirmDialog
      :open="deleting"
      :title="`Delete “${lead.name}”?`"
      message="The lead and its notes are removed."
      confirm-label="Delete lead"
      :busy="busy"
      @confirm="remove"
      @cancel="deleting = false"
    />
  </div>
</template>
