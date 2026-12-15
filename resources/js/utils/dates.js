const pad = (n) => String(n).padStart(2, '0')

/** Local calendar date as YYYY-MM-DD. */
export function toISODate(date = new Date()) {
  return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`
}

export function parseDate(value) {
  if (!value) return null
  const date = value.length === 10 ? new Date(`${value}T00:00:00`) : new Date(value)
  return Number.isNaN(date.getTime()) ? null : date
}

export function addDays(value, days) {
  const date = parseDate(value) ?? new Date()
  date.setDate(date.getDate() + days)
  return toISODate(date)
}

/** Whole days from `from` to `to`. Negative when `to` is earlier. */
export function daysBetween(from, to) {
  const a = parseDate(from)
  const b = parseDate(to)
  if (!a || !b) return 0
  a.setHours(0, 0, 0, 0)
  b.setHours(0, 0, 0, 0)
  return Math.round((b - a) / 86_400_000)
}

export function formatDate(value, options = { day: '2-digit', month: 'short', year: 'numeric' }) {
  const date = parseDate(value)
  return date ? new Intl.DateTimeFormat('en-IN', options).format(date) : '—'
}

export const formatDayMonth = (value) => formatDate(value, { day: '2-digit', month: 'short' })

export const formatDateTime = (value) =>
  formatDate(value, {
    day: '2-digit',
    month: 'short',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })

/** How long ago something started, in whole units: "12 days", "3 months", "1 year 2 months". */
export function runningFor(started, today = toISODate()) {
  const from = parseDate(started)
  const to = parseDate(today)
  if (!from || !to) return ''
  let months = (to.getFullYear() - from.getFullYear()) * 12 + to.getMonth() - from.getMonth()
  if (to.getDate() < from.getDate()) months -= 1
  const unit = (count, word) => `${count} ${word}${count === 1 ? '' : 's'}`
  if (months >= 12) {
    const years = Math.floor(months / 12)
    return months % 12 ? `${unit(years, 'year')} ${unit(months % 12, 'month')}` : unit(years, 'year')
  }
  if (months >= 1) return unit(months, 'month')
  return unit(Math.max(0, daysBetween(started, today)), 'day')
}

export function relativeDay(value, today = toISODate()) {
  if (!value) return 'Not scheduled'
  const diff = daysBetween(today, value)
  if (diff === 0) return 'Today'
  if (diff === 1) return 'Tomorrow'
  if (diff === -1) return 'Yesterday'
  return diff > 0 ? `In ${diff} days` : `${-diff} days ago`
}
