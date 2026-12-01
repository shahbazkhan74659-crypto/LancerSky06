import { LIMITS } from '@/data/constants'

export const required = (value, label = 'This field') =>
  String(value ?? '').trim() ? '' : `${label} is required.`

export function email(value, { optional = false } = {}) {
  const text = String(value ?? '').trim()
  if (!text) return optional ? '' : 'Email address is required.'
  return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(text) ? '' : 'Enter a valid email address.'
}

/** Only http(s) links are accepted, so stored links are safe to use in `href`. */
export function url(value, { optional = true } = {}) {
  const text = String(value ?? '').trim()
  if (!text) return optional ? '' : 'Link is required.'
  try {
    const parsed = new URL(text)
    if (['http:', 'https:'].includes(parsed.protocol) && parsed.hostname.includes('.')) return ''
  } catch {
    /* fall through to the message */
  }
  return 'Enter a full web address starting with https://'
}

export function phone(value, { optional = true } = {}) {
  const text = String(value ?? '').trim()
  if (!text) return optional ? '' : 'Phone number is required.'
  const digits = text.replace(/\D/g, '')
  return /^[+0-9 ()-]+$/.test(text) && digits.length >= 10 && digits.length <= 13
    ? ''
    : 'Enter a 10-digit phone number.'
}

export function password(value) {
  const length = String(value ?? '').length
  return length >= LIMITS.passwordMin && length <= LIMITS.passwordMax
    ? ''
    : `Must be between ${LIMITS.passwordMin} and ${LIMITS.passwordMax} characters.`
}

export function passwordStrength(value = '') {
  if (!value) return { score: 0, label: 'Not set' }
  if (value.length < LIMITS.passwordMin) return { score: 1, label: 'Too short' }
  let score = 2
  if (/[A-Z]/.test(value) && /[0-9]/.test(value)) score += 1
  if (/[^A-Za-z0-9]/.test(value) || value.length >= 16) score += 1
  return { score, label: ['', '', 'Fair', 'Good', 'Strong'][score] }
}

export function maxLength(value, max, label = 'This field') {
  return String(value ?? '').length > max ? `${label} must be ${max} characters or fewer.` : ''
}

/** Drop empty messages. An empty object means the form is valid. */
export const collectErrors = (errors) =>
  Object.fromEntries(Object.entries(errors).filter(([, message]) => message))
