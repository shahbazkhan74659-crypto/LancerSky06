// Limits and blank rows for the Internship form.
export const INTERNSHIP_LIMITS = {
  work: 8,
  projects: 6,
}

// Rows need an id so that moving one keeps its inputs together.
let lastId = 0
const nextId = () => ++lastId

export const newWorkItem = () => ({ id: nextId(), text: '' })
export const newBuiltProject = () => ({
  id: nextId(),
  name: '',
  category: '',
  description: '',
  tools: [],
  url: '',
})
