// Limits and blank rows for the Job form.
export const JOB_LIMITS = {
  responsibilities: 8,
  focus: 280,
  skills: 10,
  achievements: 3,
  milestones: 6,
  about: 1200,
}

// Rows need an id so that moving one keeps its inputs together.
let lastId = 0
const nextId = () => ++lastId

export const newResponsibility = () => ({ id: nextId(), role: '', text: '' })
export const newAchievement = () => ({
  id: nextId(),
  label: '',
  value: '',
  note: '',
})
export const newMilestone = () => ({
  id: nextId(),
  title: '',
  month: '',
  note: '',
})
