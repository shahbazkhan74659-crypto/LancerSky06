// Text worked out from an experience entry, for the list and the detail page. An entry has the
// shape of the Add / Edit form.
import { TYPES } from '@/data/experienceOptions'
import { plural } from '@/utils/format'

const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']

// Dates are read from the text ("2023-01-09" or "2023-01"), so no time zone can move them.
function parts(value) {
  const [year, month = 1, day = 1] = value.split('-').map(Number)
  return { year, month, day }
}

function today() {
  const now = new Date()
  return { year: now.getFullYear(), month: now.getMonth() + 1, day: now.getDate() }
}

/** "Jan 2023", or an empty text when there is no value. */
export function monthYear(value) {
  if (!value) return ''
  const { year, month } = parts(value)
  return `${MONTHS[month - 1]} ${year}`
}

/** "Jan 2023 – Mar 2025". An empty end date means the work is still going on. */
export function period(entry) {
  if (!entry.start) return ''
  return `${monthYear(entry.start)} – ${monthYear(entry.end) || 'Present'}`
}

/** Months worked, counting the first and the last one. */
export function monthsWorked(entry) {
  if (!entry.start) return 0
  const from = parts(entry.start)
  const to = entry.end ? parts(entry.end) : today()
  return Math.max(0, (to.year - from.year) * 12 + to.month - from.month + 1)
}

export function monthsText(entry) {
  const total = monthsWorked(entry)
  if (!total) return ''
  const years = Math.floor(total / 12)
  const months = total % 12
  if (!years) return plural(months, 'month', 'months')
  return months ? `${years} yr ${months} mo` : plural(years, 'year', 'years')
}

export function weeksText(entry) {
  if (!entry.start) return ''
  const utc = ({ year, month, day }) => Date.UTC(year, month - 1, day)
  const days = (utc(entry.end ? parts(entry.end) : today()) - utc(parts(entry.start))) / 86400000
  if (days < 0) return ''
  return plural(Math.max(1, Math.round(days / 7)), 'week', 'weeks')
}

export const typeLabel = (entry) => TYPES.find((type) => type.value === entry.type)?.label ?? ''

/** The line under the title's list card: the company or client, or a project's subtitle. */
export const organisation = (entry) =>
  entry.type === 'projects' ? entry.projects.subtitle : entry.company

/** A job's speciality or a freelance entry's service. */
export function speciality(entry) {
  if (entry.type === 'job') return entry.job.speciality
  if (entry.type !== 'freelance') return ''
  return (entry.freelance.serviceType?.[entry.kind] ?? '').replace(' (all)', '')
}

/** Rows with something typed or picked in them; blank form rows are not shown. */
export const filled = (rows = []) =>
  rows.filter((row) =>
    Object.entries(row).some(
      ([key, value]) => key !== 'id' && (Array.isArray(value) ? value.length : value),
    ),
  )

/** The Entry record panel: facts that the card beside it does not already show. */
export function recordRows(entry) {
  const count = (rows) => filled(rows).length
  const added = (value) => (value ? 'Added' : 'Not added')
  let rows

  if (entry.type === 'job') {
    const job = entry.job
    rows = [
      ['Total duration', monthsText(entry)],
      ['Employment', job.employmentType],
      ['Responsibilities', count(job.responsibilities)],
      ['Technical skills', job.skills?.length],
      ['Milestones', count(job.milestones)],
    ]
  } else if (entry.type === 'internship') {
    const internship = entry.internship
    rows = [
      ['Duration', monthsText(entry)],
      ['Mode', internship.mode],
      ['Department', internship.department],
      ['Projects built', count(internship.projects)],
      ['Certificate', added(internship.certificate)],
    ]
  } else if (entry.type === 'projects') {
    const project = entry.projects
    rows = [
      ['Status', project.status],
      ['Team', project.team],
      ['Platform', project.platform],
      ['Version', project.version],
      ['Screenshot', added(project.screenshot)],
    ]
  } else {
    const work = entry.freelance
    rows = [
      ['Turnaround', weeksText(entry)],
      ['Revisions', work.revisions],
      ...{
        logo: [
          ['Deliverables', count(work.deliverables)],
          ['Gallery images', work.gallery?.filter((slot) => slot.image).length],
          ['Services', work.services?.length],
        ],
        website: [
          ['Deliverables', count(work.deliverables)],
          ['Screenshot', added(work.screenshot)],
          ['Live page', added(work.liveUrl)],
        ],
        seo: [
          ['Client firms', count(work.clients)],
          ['SEO deliverables', count(work.seoDeliverables)],
          ['Result metrics', count(work.seoMetrics)],
        ],
      }[entry.kind],
    ]
  }

  return rows.filter(([, value]) => value).map(([label, value]) => ({ label, value }))
}
