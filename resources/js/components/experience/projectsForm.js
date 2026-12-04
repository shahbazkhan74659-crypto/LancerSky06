// Limits and blank rows for the Projects form.
export const PROJECT_LIMITS = {
  problem: 600,
  features: 6,
}

// Rows need an id so that moving one keeps its inputs together.
let lastId = 0
const nextId = () => ++lastId

export const newFeature = () => ({ id: nextId(), title: '', note: '' })
