// What the service form allows, and its checks. The same limits are on the inputs (maxlength).
import { LIMITS } from '@/data/constants'

export const SERVICE_LIMITS = {
  title: LIMITS.serviceTitle,
  summary: LIMITS.serviceSummary,
  tags: LIMITS.serviceTags,
  description: 300,
  pointsMin: 4,
  pointsMax: 6,
  point: 70,
  solution: 400,
  hook: 140,
  pitch: LIMITS.pitch,
}

let rowId = 0
/** A blank row of key points; the form needs an id per row. */
export const newPoint = (text = '') => ({ id: `p${++rowId}`, text })

/** The messages for a form, by field. Empty when everything is fine. */
export function validateService(form) {
  const errors = {}
  const text = (value) => String(value ?? '').trim()

  if (!text(form.title)) errors.title = 'Enter a title.'
  if (!text(form.summary)) errors.summary = 'Write a short summary.'
  if (!form.tags.length) errors.tags = 'Add at least one tag.'
  if (!text(form.description)) errors.description = 'Write a short explanation.'
  if (form.points.filter((point) => text(point.text)).length < SERVICE_LIMITS.pointsMin) {
    errors.points = `Add at least ${SERVICE_LIMITS.pointsMin} key points.`
  }
  if (!text(form.pitch)) errors.pitch = 'Write the pitch message.'
  return errors
}

/** The form's values in the shape the store keeps: trimmed, with empty key points left out. */
export function serviceFromForm(form) {
  const trim = (value) => String(value ?? '').trim()
  return {
    title: trim(form.title),
    summary: trim(form.summary),
    tags: [...form.tags],
    description: trim(form.description),
    points: form.points.map((point) => trim(point.text)).filter(Boolean),
    solution: trim(form.solution),
    hook: trim(form.hook),
    pitch: form.pitch.trim(),
  }
}
