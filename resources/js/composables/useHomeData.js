// Everything the Home page shows. The leads and the running projects are the signed-in user's
// own, from the server; the rest is still sample data.
import { computed } from 'vue'

import { CLOSED_STAGES } from '@/data/constants'
import { sampleActivity, sampleClients, sampleDirectory } from '@/data/sample'
import { useLeadsStore } from '@/stores/leads'
import { useProjectsStore } from '@/stores/projects'
import { daysBetween, toISODate } from '@/utils/dates'

export function useHomeData() {
  const today = toISODate()
  const store = useLeadsStore()
  store.load()
  const leads = computed(() => store.leads)
  const counts = computed(() => store.counts)
  const failed = computed(() => store.status === 'error')
  const ready = computed(() => store.status === 'ready')

  /** Open leads with a scheduled follow-up, soonest first. */
  const followUps = computed(() =>
    store.leads
      .filter((lead) => lead.followUp && !CLOSED_STAGES.includes(lead.status))
      .sort((a, b) => a.followUp.localeCompare(b.followUp)),
  )

  const isOverdue = (lead) => daysBetween(today, lead.followUp) < 0

  /** The clients being worked with now: three at a time. */
  const clients = sampleClients.slice(0, 3)

  /** Only the projects that are running (in progress), the one started last first. */
  const projectStore = useProjectsStore()
  projectStore.load()
  const projects = computed(() =>
    projectStore.items
      .filter((project) => project.status === 'progress')
      .sort((a, b) => b.started.localeCompare(a.started) || b.id - a.id),
  )

  return {
    today,
    leads,
    directory: sampleDirectory,
    counts,
    failed,
    ready,
    followUps,
    overdue: computed(() => followUps.value.filter(isOverdue)),
    isOverdue,
    clients,
    projects,
    projectsStatus: computed(() => projectStore.status),
    reloadProjects: () => projectStore.load(),
    activity: sampleActivity,
  }
}
