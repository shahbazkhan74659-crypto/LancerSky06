// The signed-in user's profile, read from the server (GET /api/profile). The server decides
// everything; this store only asks and remembers the answer. Saving is not built yet.
import { defineStore } from 'pinia'
import { ref } from 'vue'

import { http } from '@/lib/http'

/** The server's snake_case answer, in the names the Profile page and `profileCompleteness` use. */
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
    // Photos cannot be served until the upload exists.
    photo: '',
  }
}

export const useProfileStore = defineStore('profile', () => {
  /** The profile, or null when none has been made yet (or before the first load). */
  const profile = ref(null)
  /** 'idle' before the first load, then 'loading', 'ready' or 'error'. */
  const status = ref('idle')

  /** Never throws. Old data is cleared first, so another account never sees stale values. */
  async function load() {
    profile.value = null
    status.value = 'loading'
    try {
      const response = await http.get('/api/profile')
      // The server answers the profile itself, or 204 with an empty body when none exists yet.
      profile.value = response.data ? fromServer(response.data) : null
      status.value = 'ready'
    } catch {
      status.value = 'error'
    }
  }

  return { profile, status, load }
})
