export const pad2 = (n) => String(n).padStart(2, '0')

const inr = new Intl.NumberFormat('en-IN', {
  style: 'currency',
  currency: 'INR',
  maximumFractionDigits: 0,
})
/** Rupees with Indian grouping, e.g. ₹3,40,000. */
export const formatINR = (value) => inr.format(Number(value) || 0)

/** A phone number as a link that starts a call. */
export const telHref = (phone = '') => `tel:${phone.replace(/[^0-9+]/g, '')}`

export function initials(name = '') {
  const parts = name.trim().split(/\s+/).filter(Boolean)
  if (!parts.length) return '?'
  const last = parts.length > 1 ? parts[parts.length - 1][0] : ''
  return (parts[0][0] + last).toUpperCase()
}

export function formatBytes(bytes) {
  if (bytes < 1024) return `${bytes} B`
  if (bytes < 1024 * 1024) return `${Math.round(bytes / 1024)} KB`
  return `${(bytes / 1024 / 1024).toFixed(1)} MB`
}

/** A web address without its scheme and trailing slash, for showing as link text. */
export const displayUrl = (url = '') => url.replace(/^https?:\/\//i, '').replace(/\/$/, '')

export const plural = (count, word, many = `${word}s`) => `${count} ${count === 1 ? word : many}`

/** A WhatsApp chat link for an Indian number, with the message ready to send. */
export function whatsappHref(phone = '', text = '') {
  let digits = phone.replace(/\D/g, '')
  if (digits.length === 10) digits = `91${digits}`
  return `https://wa.me/${digits}${text ? `?text=${encodeURIComponent(text)}` : ''}`
}
