// The signed-in user's profile: read (GET /api/profile) and saved (POST /api/profile) on the
// server. The server decides everything; this store only asks and remembers the answer.
import { defineStore } from 'pinia'
import { ref } from 'vue'

import { errorInfo, http } from '@/lib/http'
import { useAuthStore } from '@/stores/auth'

/** The server's snake_case answer, in the names the pages and `profileCompleteness` use. */
function fromServer(data) {
  return {
    name: data.name,
    city: data.city,
    state: data.state,
    availability: data.availability,
    workType: data.work_type ?? '',
    portfolio: data.portfolio_url ?? '',
    bio: data.bio ?? '',
    territory: data.territory_focus ?? '',
    stack: data.primary_stack ?? '',
    billing: data.billing ?? '',
    response: data.response_time ?? '',
    skills: data.skills ?? [],
    primarySkills: data.primary_skills ?? [],
    // An address only the signed-in owner can read, or '' when there is no photo.
    photo: data.photo_url ?? '',
  }
}

/** The form's names, in the server's snake_case names. */
const TEXT_FIELDS = {
  name: 'name',
  city: 'city',
  state: 'state',
  availability: 'availability',
  workType: 'work_type',
  portfolio: 'portfolio_url',
  bio: 'bio',
  territory: 'territory_focus',
  stack: 'primary_stack',
  billing: 'billing',
  response: 'response_time',
}

/** The page's field name for a server field name, e.g. `work_type` -> `workType`. */
const FORM_FIELD = Object.fromEntries(Object.entries(TEXT_FIELDS).map(([page, api]) => [api, page]))

export const useProfileStore = defineStore('profile', () => {
  /** The profile, or null when none has been made yet (or before the first load). */
  const profile = ref(null)
  /** 'idle' before the first load, then 'loading', 'ready' or 'error'. */
  const status = ref('idle')
  /** The account the stored profile belongs to. */
  const loadedFor = ref(null)

  /**
   * Never throws. The page shows what is already stored while this refreshes it, so coming
   * back to Profile does not flash empty; another account's data is cleared first.
   */
  async function load() {
    const userId = useAuthStore().user?.id ?? null
    if (loadedFor.value !== userId) profile.value = null
    status.value = 'loading'
    try {
      const response = await http.get('/api/profile')
      // The server answers the profile itself, or 204 with an empty body when none exists yet.
      profile.value = response.data ? fromServer(response.data) : null
      loadedFor.value = userId
      status.value = 'ready'
    } catch {
      status.value = 'error'
    }
  }

  /**
   * Save the whole form. `photoFile` is a newly picked photo (or null) and `removePhoto`
   * deletes the stored one. Never throws: { ok: true } or { ok: false, error, fieldErrors },
   * where `fieldErrors` uses the form's own field names.
   */
  async function save(fields, { photoFile = null, removePhoto = false } = {}) {
    const body = new FormData()
    for (const [page, api] of Object.entries(TEXT_FIELDS)) body.append(api, fields[page] ?? '')
    for (const skill of fields.skills) body.append('skills[]', skill)
    for (const skill of fields.primarySkills) body.append('primary_skills[]', skill)
    for (const id of fields.shownExperiences ?? []) body.append('shown_experiences[]', id)
    if (photoFile) body.append('photo', photoFile)
    else if (removePhoto) body.append('remove_photo', '1')

    try {
      const response = await http.post('/api/profile', body)
      profile.value = fromServer(response.data)
      loadedFor.value = useAuthStore().user?.id ?? null
      status.value = 'ready'
      return { ok: true }
    } catch (failure) {
      const error = errorInfo(failure)
      if (error.status === 419) await http.get('/api/me').catch(() => {}) // fresh CSRF cookie
      const fieldErrors = {}
      for (const [name, message] of Object.entries(error.fieldErrors)) {
        // `skills.2` and `primary_skills.0` belong to their list.
        const base = name.split('.')[0]
        const listField = { primary_skills: 'primarySkills', shown_experiences: 'shownExperiences' }
        fieldErrors[FORM_FIELD[base] ?? listField[base] ?? base] ??= message
      }
      return { ok: false, error, fieldErrors }
    }
  }

  return { profile, status, load, save }
})
