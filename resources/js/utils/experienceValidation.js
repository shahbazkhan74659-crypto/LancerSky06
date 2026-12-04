// What an experience needs before it can be saved. The same rules are to be repeated in Laravel
// when the backend is built: a check in the browser can always be bypassed.

const filled = (value) =>
  Array.isArray(value)
    ? value.length > 0
    : Boolean(typeof value === 'string' ? value.trim() : value)

// For each list: the fields a row needs once anything at all is filled in it.
const ROW_RULES = {
  responsibilities: { text: 'Describe the responsibility.' },
  achievements: { label: 'Say what got better.', value: 'Say by how much.' },
  milestones: { title: 'Give the milestone a title.' },
  builtProjects: { name: 'Name the project.' },
  features: { title: 'Give the feature a title.' },
  deliverables: { title: 'Give the deliverable a title.' },
  gallery: { image: 'Add an image, or clear the caption.' },
  websiteMetrics: { label: 'Add a label.', value: 'Add a value.' },
  seoMetrics: { label: 'Add a label.', value: 'Add a value.' },
  clients: { name: 'Add the client’s name.' },
}

function checkRows(errors, list, rows) {
  for (const row of rows) {
    const started = Object.entries(row).some(([key, value]) => key !== 'id' && filled(value))
    if (!started) continue // a completely empty row is simply not saved
    for (const [field, message] of Object.entries(ROW_RULES[list])) {
      if (!filled(row[field])) errors[`${list}.${row.id}.${field}`] = message
    }
  }
}

/** The lists each form shows, for the type and the Freelance layout on screen. */
function lists(form, type, kind) {
  if (type === 'job') {
    const { responsibilities, achievements, milestones } = form.job
    return { responsibilities, achievements, milestones }
  }
  if (type === 'internship') return { builtProjects: form.internship.projects }
  if (type === 'projects') return { features: form.projects.features }
  const { deliverables, gallery, websiteMetrics, seoMetrics, clients } = form.freelance
  return {
    logo: { deliverables, gallery },
    website: { websiteMetrics, deliverables },
    seo: { seoMetrics, clients },
  }[kind]
}

/**
 * Checks the form on screen. Returns a message for each thing that is missing, keyed by the
 * field's name, or "list.rowId.field" for a row. An empty object means nothing is missing.
 */
export function validateExperience(form, type, kind) {
  const errors = {}
  if (!filled(form.title)) errors.title = 'Enter a title.'
  if (type !== 'projects' && !filled(form.company)) {
    errors.company = type === 'freelance' ? 'Enter the client.' : 'Enter the company.'
  }
  if (!filled(form.description)) errors.description = 'Write a short description.'
  if (!filled(form.start)) errors.start = 'Pick a start date.'

  for (const [list, rows] of Object.entries(lists(form, type, kind))) {
    checkRows(errors, list, rows)
  }
  return errors
}
