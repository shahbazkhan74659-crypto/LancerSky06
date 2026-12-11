// The leads shown on the Clients page. Sample data held in memory, so changes are lost on a
// reload; when the leads API exists, this file is what changes.
import { defineStore } from 'pinia'
import { computed, ref } from 'vue'

import { CLOSED_STAGES, LEAD_STAGES } from '@/data/constants'
import { sampleLeads } from '@/data/sample'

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

  return { leads, counts, clients, active, byId, setStatus, scheduleFollowUp }
})
