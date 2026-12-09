export const PITCH_VARIABLES = ['[Client Name]', '[Business Name]', '[City/Area]', '[Your Name]']

/** A pitch with its placeholders replaced. A value that is not known leaves its placeholder. */
export function fillPitch(template, lead, profile) {
  const values = {
    '[Client Name]': lead?.contact,
    '[Business Name]': lead?.name,
    '[City/Area]': lead?.city,
    '[Your Name]': profile?.name,
  }
  return PITCH_VARIABLES.reduce(
    (text, key) => (values[key] ? text.replaceAll(key, values[key]) : text),
    template,
  )
}
