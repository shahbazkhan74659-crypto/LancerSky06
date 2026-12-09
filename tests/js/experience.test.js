import { createPinia, setActivePinia } from 'pinia'
import { beforeEach, describe, expect, it, vi } from 'vitest'
import { createMemoryHistory } from 'vue-router'

import { http } from '@/lib/http'
import { createAppRouter } from '@/router'
import { useAuthStore } from '@/stores/auth'
import { hasOwnField } from '@/utils/experienceSaving'

describe('hasOwnField', () => {
  it('knows the keys a field shows itself', () => {
    expect(hasOwnField('title')).toBe(true)
    expect(hasOwnField('link')).toBe(true)
    expect(hasOwnField('milestones.r3.title')).toBe(true)
    expect(hasOwnField('builtProjects.r1.name')).toBe(true)
    expect(hasOwnField('gallery.g4.image')).toBe(true)
  })

  it('leaves the rest for the list above the Save bar', () => {
    expect(hasOwnField('kind')).toBe(false)
    expect(hasOwnField('location')).toBe(false)
    expect(hasOwnField('job.skills.2')).toBe(false)
    expect(hasOwnField('responsibilities.r2.role')).toBe(false)
    expect(hasOwnField('job.responsibilities')).toBe(false)
  })
})

describe('adding an experience', () => {
  const entries = (count) =>
    Array.from({ length: count }, (_, index) => ({
      id: index + 1,
      type: 'job',
      title: `Entry ${index + 1}`,
      job: {},
    }))

  async function open(count) {
    setActivePinia(createPinia())
    useAuthStore().user = { id: 1, email: 'owner@example.com' }
    vi.spyOn(http, 'get').mockResolvedValue({ data: entries(count) })
    const router = createAppRouter(createMemoryHistory())
    await router.push('/experience/new')
    return router
  }

  beforeEach(() => {
    vi.restoreAllMocks()
  })

  it('opens below the limit', async () => {
    const router = await open(14)
    expect(router.currentRoute.value.name).toBe('experience-new')
  })

  it('goes back to the list at the limit', async () => {
    const router = await open(15)
    expect(router.currentRoute.value.name).toBe('experience')
  })

  it('opens when the list cannot be loaded', async () => {
    setActivePinia(createPinia())
    useAuthStore().user = { id: 1, email: 'owner@example.com' }
    vi.spyOn(http, 'get').mockRejectedValue(new Error('offline'))
    const router = createAppRouter(createMemoryHistory())
    await router.push('/experience/new')
    expect(router.currentRoute.value.name).toBe('experience-new')
  })
})
