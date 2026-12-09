// Between the form and the server: what to send, which pictures changed, and where a server
// error belongs on the form.

const PICTURE_FIELDS = ['certificate', 'screenshot', 'gallery']

/** The pictures a form shows, by slot, for the type and Freelance layout on screen. */
export function pictureSlots(form, type, kind) {
  if (type === 'internship') {
    return [{ purpose: 'certificate', position: 0, image: form.internship.certificate }]
  }
  if (type === 'projects') {
    return [{ purpose: 'screenshot', position: 0, image: form.projects.screenshot }]
  }
  if (type === 'freelance' && kind === 'website') {
    return [{ purpose: 'screenshot', position: 0, image: form.freelance.screenshot }]
  }
  if (type === 'freelance' && kind === 'logo') {
    return form.freelance.gallery.map(({ image, caption }, position) => ({
      purpose: 'gallery',
      position,
      image,
      caption,
    }))
  }
  return []
}

/** What has to be uploaded, re-captioned or deleted to get from `before` to `after`. */
export function pictureChanges(before, after) {
  const changes = []
  for (const slot of after) {
    const old = before.find(
      (other) => other.purpose === slot.purpose && other.position === slot.position,
    )
    if (slot.image instanceof File) {
      changes.push({ ...slot, file: slot.image })
    } else if (!slot.image && old?.image) {
      changes.push({ remove: old.image.id })
    } else if (slot.image && slot.caption !== undefined && slot.caption !== old?.caption) {
      changes.push({ ...slot, file: null })
    }
  }
  return changes
}

/** The experience without its pictures; they are sent one by one afterwards. */
export function requestBody(form, type, kind, end) {
  const { title, company, link, location, start, description, about } = form
  const details = Object.fromEntries(
    Object.entries(form[type]).filter(([key]) => !PICTURE_FIELDS.includes(key)),
  )
  return {
    type,
    kind: type === 'freelance' ? kind : null,
    title,
    company,
    link,
    location,
    start,
    end,
    description,
    about,
    [type]: details,
  }
}

// The fields that show their own server message (see the `errors[...]` uses in the form
// components). Any other message has no place of its own and is listed above the Save bar.
const FIELD_KEYS = /^(title|company|link|start|end|description)$/
const ROW_FIELD_KEYS =
  /^(deliverables\.[^.]+\.title|gallery\.[^.]+\.image|(websiteMetrics|seoMetrics)\.[^.]+\.(label|value)|clients\.[^.]+\.name|builtProjects\.[^.]+\.name|responsibilities\.[^.]+\.text|achievements\.[^.]+\.(label|value)|milestones\.[^.]+\.title|features\.[^.]+\.title)$/

/** Whether a field of the form shows the server's message for this error key itself. */
export function hasOwnField(key) {
  return FIELD_KEYS.test(key) || ROW_FIELD_KEYS.test(key)
}

// The server names a row by its position; the form names it by its list and row id.
const LIST_NAMES = { 'internship.projects': 'builtProjects' }

/**
 * Server messages under the form's own field names, e.g. "job.skills.2" or
 * "job.milestones.0.title" -> "milestones.<row id>.title".
 */
export function formErrors(fieldErrors, form, type) {
  const errors = {}
  for (const [name, message] of Object.entries(fieldErrors)) {
    const [head, list, index, field] = name.split('.')
    if (head !== type) {
      errors[name] = message
      continue
    }
    const row = index === undefined ? null : form[type][list]?.[Number(index)]
    if (row?.id !== undefined && field) {
      errors[`${LIST_NAMES[`${type}.${list}`] ?? list}.${row.id}.${field}`] = message
    } else {
      errors[name] = message
    }
  }
  return errors
}
