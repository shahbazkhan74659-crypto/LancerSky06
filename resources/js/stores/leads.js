// The leads shown on the Clients page. Sample data held in memory, so changes are lost on a
// reload; when the leads API exists, this file is what changes.
import { defineStore } from 'pinia'
import { computed, ref } from 'vue'

import { CLOSED_STAGES, LEAD_STAGES } from '@/data/constants'
import { sampleLeads } from '@/data/sample'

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

/** What was typed, tidied: text trimmed, the value and score as numbers, no date as null. */
function clean(input) {
  const lead = { ...input }
  for (const [key, value] of Object.entries(lead)) {
    if (typeof value === 'string') lead[key] = value.trim()
  }
  lead.value = Number(String(lead.value).replace(/\D/g, '')) || 0
  lead.score = lead.score === '' || lead.score === null ? null : Number(lead.score)
  lead.followUp = lead.followUp || null
  lead.needs = [...lead.needs]
  return lead
}

export const useLeadsStore = defineStore('leads', () => {
  const leads = ref(sampleLeads())

  const byId = (id) => leads.value.find((lead) => lead.id === id)

  const counts = computed(() => {
    const result = Object.fromEntries(LEAD_STAGES.map((stage) => [stage.id, 0]))
    leads.value.forEach((lead) => (result[lead.status] += 1))
    return result
  })
  const clients = computed(() => leads.value.filter((lead) => lead.status === 'won'))
  const active = computed(() =>
    leads.value.filter((lead) => lead.status !== 'won' && !CLOSED_STAGES.includes(lead.status)),
  )

  const touch = (lead) => (lead.updatedAt = new Date().toISOString())

  /** Adds a lead at the top of the register, with the next free LD-000 code. */
  function add(input) {
    const highest = Math.max(0, ...leads.value.map((lead) => Number(lead.code.slice(3))))
    const code = `LD-${String(highest + 1).padStart(3, '0')}`
    const lead = { ...emptyLead(), ...clean(input), id: `lead-${code}`, code, notes: [] }
    touch(lead)
    leads.value.unshift(lead)
    return lead
  }

  function update(id, input) {
    const lead = byId(id)
    if (!lead) return null
    Object.assign(lead, clean(input))
    touch(lead)
    return lead
  }

  function setStatus(id, status) {
    const lead = byId(id)
    if (!lead || lead.status === status) return
    lead.status = status
    touch(lead)
  }

  function scheduleFollowUp(id, date, note) {
    const lead = byId(id)
    if (!lead || !date) return
    lead.followUp = date
    lead.followUpNote = note.trim()
    touch(lead)
  }

  return { leads, counts, clients, active, byId, add, update, setStatus, scheduleFollowUp }
})
