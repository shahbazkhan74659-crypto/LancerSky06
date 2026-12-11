// The leads shown on the Clients page. Sample data held in memory, so changes are lost on a
// reload; when the leads API exists, this file is what changes.
import { defineStore } from 'pinia'
import { computed, ref } from 'vue'

import { CLOSED_STAGES, LEAD_STAGES, stageById } from '@/data/constants'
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

  let entries = 0
  const nextId = (kind) => `${kind}-new-${(entries += 1)}`

  /** Records a change on the lead's timeline, newest first. */
  function log(lead, type, text) {
    const at = new Date().toISOString()
    lead.activity.unshift({ id: nextId('act'), at, type, text })
    lead.updatedAt = at
  }
  const logStatus = (lead) => log(lead, 'status', `Marked “${stageById(lead.status).label}”.`)

  /** Adds a lead at the top of the register, with the next free LD-000 code. */
  function add(input) {
    const highest = Math.max(0, ...leads.value.map((lead) => Number(lead.code.slice(3))))
    const code = `LD-${String(highest + 1).padStart(3, '0')}`
    const lead = {
      ...emptyLead(),
      ...clean(input),
      id: `lead-${code}`,
      code,
      createdAt: new Date().toISOString(),
      notes: [],
      activity: [],
    }
    log(lead, 'created', 'Lead added to your register.')
    leads.value.unshift(lead)
    return lead
  }

  function update(id, input) {
    const lead = byId(id)
    if (!lead) return null
    const before = lead.status
    Object.assign(lead, clean(input))
    if (lead.status !== before) logStatus(lead)
    else log(lead, 'updated', 'Details updated.')
    return lead
  }

  function setStatus(id, status) {
    const lead = byId(id)
    if (!lead || lead.status === status) return
    lead.status = status
    logStatus(lead)
  }

  function scheduleFollowUp(id, date, note) {
    const lead = byId(id)
    if (!lead || !date) return
    lead.followUp = date
    lead.followUpNote = note.trim()
    log(lead, 'followup', 'Follow-up scheduled.')
  }

  function completeFollowUp(id) {
    const lead = byId(id)
    if (!lead?.followUp) return
    lead.followUp = null
    lead.followUpNote = ''
    log(lead, 'followup-done', 'Follow-up completed.')
  }

  /** Adds a dated note. Returns false when there is nothing to add. */
  function addNote(id, text) {
    const lead = byId(id)
    if (!lead || !text.trim()) return false
    const at = new Date().toISOString()
    lead.notes.unshift({ id: nextId('note'), at, kind: 'Note', text: text.trim() })
    log(lead, 'note', 'Note added.')
    return true
  }

  function remove(id) {
    leads.value = leads.value.filter((lead) => lead.id !== id)
  }

  return {
    leads,
    counts,
    clients,
    active,
    byId,
    add,
    update,
    setStatus,
    scheduleFollowUp,
    completeFollowUp,
    addNote,
    remove,
  }
})
