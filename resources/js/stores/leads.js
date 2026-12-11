// The signed-in user's leads and clients, read and saved on the server. A lead here has the
// names of the lead form plus `id`, `code`, `notes`, `activity`, `createdAt` and `updatedAt`.
// The server sends the list newest first, which is the order the page shows. Every change is
// answered with the whole lead, which replaces the stored one.
import { defineStore } from 'pinia'
import { computed, ref } from 'vue'

import { CLOSED_STAGES, LEAD_STAGES } from '@/data/constants'
import { errorInfo, http } from '@/lib/http'
import { useAuthStore } from '@/stores/auth'

const API = '/api/leads'

/** Every field of a lead that the form edits, blank. */
export const emptyLead = () => ({
  name: '',
  category: '',
  city: '',
  address: '',
  contact: '',
  role: '',
  phone: '',
  whatsapp: '',
  email: '',
  website: '',
  social: '',
  needs: [],
  value: 0,
  priority: false,
  status: 'new',
  followUp: null,
  followUpNote: '',
  description: '',
  persona: '',
  personaNote: '',
  scope: '',
  scopeNote: '',
  score: null,
  scoreNote: '',
})

/** A failed call in one shape, and a fresh CSRF cookie when the old one expired. */
async function failed(failure) {
  const error = errorInfo(failure)
  if (error.status === 419) await http.get('/api/me').catch(() => {})
  const message =
    error.status === 0
      ? 'The server could not be reached.'
      : error.status === 419
        ? 'Your session was refreshed. Please try again.'
        : error.status === 404
          ? 'This lead no longer exists.'
          : error.message || 'Something went wrong. Please try again.'
  // `needs.1` belongs to its list.
  const fieldErrors = {}
  for (const [name, text] of Object.entries(error.fieldErrors)) {
    fieldErrors[name.split('.')[0]] ??= text
  }
  return { ok: false, status: error.status, error: message, fieldErrors }
}

export const useLeadsStore = defineStore('leads', () => {
  /** Newest first, as the server sends them. */
  const leads = ref([])
  /** 'idle' before the first load, then 'loading', 'ready' or 'error'. */
  const status = ref('idle')
  /** The account the stored leads belong to. */
  const loadedFor = ref(null)

  /** Never throws. What is already stored stays on screen while it refreshes. */
  async function load() {
    const userId = useAuthStore().user?.id ?? null
    if (loadedFor.value !== userId) leads.value = []
    status.value = 'loading'
    try {
      const response = await http.get(API)
      leads.value = response.data
      loadedFor.value = userId
      status.value = 'ready'
    } catch {
      status.value = 'error'
    }
  }

  // Ids are numbers from the server but strings in an address, so they are compared as text.
  const byId = (id) => leads.value.find((lead) => String(lead.id) === String(id))

  const counts = computed(() => {
    const result = Object.fromEntries(LEAD_STAGES.map((stage) => [stage.id, 0]))
    leads.value.forEach((lead) => (result[lead.status] += 1))
    return result
  })
  const clients = computed(() => leads.value.filter((lead) => lead.status === 'won'))
  /** Not lost or declined: the ones worth contacting, clients included. */
  const open = computed(() => leads.value.filter((lead) => !CLOSED_STAGES.includes(lead.status)))
  /** Still being worked on: open and not yet won. */
  const active = computed(() => open.value.filter((lead) => lead.status !== 'won'))

  /** Runs one request that answers with a lead. { ok: true, id } or { ok: false, … }. */
  async function send(request) {
    try {
      const saved = (await request()).data
      const at = leads.value.findIndex((lead) => lead.id === saved.id)
      if (at === -1) leads.value.unshift(saved)
      else leads.value[at] = saved
      return { ok: true, id: saved.id }
    } catch (failure) {
      return failed(failure)
    }
  }

  /** Create (no id) or change, from the form's values. */
  const save = (id, data) =>
    send(() => (id ? http.put(`${API}/${id}`, data) : http.post(API, data)))

  const setStatus = (id, value) => send(() => http.patch(`${API}/${id}/status`, { status: value }))

  const scheduleFollowUp = (id, date, note) =>
    send(() => http.put(`${API}/${id}/follow-up`, { date, note }))

  const completeFollowUp = (id) => send(() => http.post(`${API}/${id}/follow-up/done`))

  const addNote = (id, body) => send(() => http.post(`${API}/${id}/notes`, { body }))

  async function remove(id) {
    try {
      await http.delete(`${API}/${id}`)
    } catch (failure) {
      // Already gone is as good as deleted.
      if (failure?.response?.status !== 404) return failed(failure)
    }
    leads.value = leads.value.filter((lead) => String(lead.id) !== String(id))
    return { ok: true }
  }

  return {
    leads,
    status,
    load,
    byId,
    counts,
    clients,
    open,
    active,
    save,
    setStatus,
    scheduleFollowUp,
    completeFollowUp,
    addNote,
    remove,
  }
})
