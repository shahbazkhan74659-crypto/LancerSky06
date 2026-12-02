const CHECKS = [
  'name',
  'headline',
  'city',
  'state',
  'portfolio',
  'bio',
  'photo',
  'skills',
  'territory',
  'stack',
]

/** Share of the main profile fields that are filled in, as a whole percentage. */
export function profileCompleteness(profile) {
  const filled = CHECKS.filter((key) => {
    const value = profile[key]
    return Array.isArray(value) ? value.length > 0 : Boolean(String(value ?? '').trim())
  })
  return Math.round((filled.length / CHECKS.length) * 100)
}
