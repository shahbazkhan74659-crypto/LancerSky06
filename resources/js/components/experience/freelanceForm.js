// Limits, card order and blank rows for the three Freelance forms.
export const FREELANCE_LIMITS = {
  brief: 400,
  outcome: 300,
  deliverables: 8,
  gallery: 4,
  websiteMetrics: 2,
  seoMetrics: 3,
  clients: 8,
  seoDeliverables: 8,
}

// The cards each sub-type shows after Description, in order. They are numbered from 03 in this order.
export const FREELANCE_CARDS = {
  logo: ['brief', 'deliverables', 'gallery', 'services', 'outcome'],
  website: ['screenshot', 'stack', 'brief', 'deliverables', 'outcome'],
  seo: ['results', 'clients', 'seo', 'brief', 'outcome'],
}

// Rows need an id so that moving one keeps its inputs together.
let lastId = 0
const nextId = () => ++lastId

export const newDeliverable = () => ({ id: nextId(), title: '', note: '' })
export const newGallerySlot = () => ({ id: nextId(), image: null, caption: '' })
export const newMetric = () => ({ id: nextId(), label: '', value: '', note: '' })
export const newClientProject = () => ({ id: nextId(), name: '', description: '', result: '' })
export const newSeoDeliverable = () => ({ id: nextId(), text: '' })
