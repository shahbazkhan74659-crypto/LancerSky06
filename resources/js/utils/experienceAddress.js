// An experience's address is its id and its title: /experience/12-billing-console. Only the
// id finds it; the words are for reading, so a renamed entry's old address still works.

export function experienceSlug({ id, title }) {
  const words = (title ?? '')
    .toLowerCase()
    // Letters and digits of any language; combining marks keep Indian scripts whole.
    .replace(/[^\p{L}\p{M}\p{N}]+/gu, '-')
    .slice(0, 60)
    .replace(/^-+|-+$/g, '')
  return words ? `${id}-${words}` : String(id)
}

/** The id at the start of an address, or null. */
export function experienceId(slug) {
  const match = /^(\d+)(-|$)/.exec(slug ?? '')
  return match ? Number(match[1]) : null
}
