export const pad2 = (n) => String(n).padStart(2, '0')

export function initials(name = '') {
  const parts = name.trim().split(/\s+/).filter(Boolean)
  if (!parts.length) return '?'
  const last = parts.length > 1 ? parts[parts.length - 1][0] : ''
  return (parts[0][0] + last).toUpperCase()
}

/** A web address without its scheme and trailing slash, for showing as link text. */
export const displayUrl = (url = '') => url.replace(/^https?:\/\//i, '').replace(/\/$/, '')

export const plural = (count, word, many = `${word}s`) => `${count} ${count === 1 ? word : many}`
