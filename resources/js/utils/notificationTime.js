// How the bell panel words a notification's time. `at` is an ISO time from the server.
import { daysBetween, formatDayMonth, parseDate, relativeDay, toISODate } from '@/utils/dates'

/** "Just now", "18m ago", "1h ago", then the day and month ("14 Dec") from yesterday on. */
export function tileTime(at, now = new Date()) {
  const date = parseDate(at)
  if (!date) return ''
  const minutes = Math.floor((now - date) / 60_000)
  if (minutes < 1) return 'Just now'
  if (minutes < 60) return `${minutes}m ago`
  if (daysBetween(toISODate(date), toISODate(now)) === 0) return `${Math.floor(minutes / 60)}h ago`
  return formatDayMonth(toISODate(date))
}

/** The clock time ("00:05"), used by the daily-task tile. */
export function clockTime(at) {
  const date = parseDate(at)
  return date ? new Intl.DateTimeFormat('en-IN', { hour: '2-digit', minute: '2-digit', hour12: false }).format(date) : ''
}

/** The Marked Read day heading: "Today", "Yesterday", or the day and month ("14 Dec"). */
export function dayHeading(at, now = new Date()) {
  const date = parseDate(at)
  if (!date) return ''
  const today = toISODate(now)
  const day = toISODate(date)
  const word = relativeDay(day, today)
  return word === 'Today' || word === 'Yesterday' ? word : formatDayMonth(day)
}
