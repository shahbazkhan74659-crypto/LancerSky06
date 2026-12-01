// Everything the Home page shows about leads. It reads the sample data for now;
// when the leads API exists, only this file has to change.
import { CLOSED_STAGES, LEAD_STAGES } from '@/data/constants'
import { sampleDirectory, sampleLeads, sampleProfile } from '@/data/sample'
import { daysBetween, toISODate } from '@/utils/dates'

export function useHomeData() {
  const today = toISODate()
  const leads = sampleLeads(today)

  const counts = Object.fromEntries(LEAD_STAGES.map((stage) => [stage.id, 0]))
  leads.forEach((lead) => (counts[lead.status] += 1))

  /** Open leads with a scheduled follow-up, soonest first. */
  const followUps = leads
    .filter((lead) => lead.followUp && !CLOSED_STAGES.includes(lead.status))
    .sort((a, b) => a.followUp.localeCompare(b.followUp))

  const isOverdue = (lead) => daysBetween(today, lead.followUp) < 0

  /** Businesses in the directory that are not saved as a lead yet. */
  const suggestions = sampleDirectory
    .filter((entry) => !leads.some((lead) => lead.directoryId === entry.id))
    .slice(0, 3)

  return {
    today,
    profile: sampleProfile,
    leads,
    directory: sampleDirectory,
    counts,
    followUps,
    overdue: followUps.filter(isOverdue),
    isOverdue,
    suggestions,
  }
}
