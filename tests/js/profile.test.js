import { flushPromises, mount } from '@vue/test-utils'
import { createPinia, setActivePinia } from 'pinia'
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest'
import { createMemoryHistory, RouterView } from 'vue-router'

import { http } from '@/lib/http'
import { createAppRouter } from '@/router'
import { useAuthStore } from '@/stores/auth'

// What GET /api/profile answers (the server sends it without a `data` wrapper).
const SERVER_PROFILE = {
  name: 'Test Owner',
  city: 'Silvassa',
  state: 'Dadra and Nagar Haveli',
  availability: 'busy',
  work_type: 'Project & contract',
  portfolio_url: 'https://example.com/portfolio',
  bio: 'A short bio for tests.',
  territory_focus: 'DNH',
  primary_stack: 'PHP / Laravel',
  billing: 'Milestone based',
  response_time: 'Within 4 hours',
  skills: ['Laravel', 'Vue', 'SEO', 'Tailwind CSS'],
  primary_skills: ['Laravel', 'Vue', 'SEO'],
}

let wrapper

async function openProfile(answer, projects = []) {
  // The page also asks for the experiences and the projects; everything else is the profile.
  const get = vi.spyOn(http, 'get')
  get.mockImplementation((url) => {
    if (url === '/api/experiences') return Promise.resolve({ data: [] })
    if (url === '/api/projects') return Promise.resolve({ data: projects })
    return answer instanceof Error ? Promise.reject(answer) : Promise.resolve({ data: answer })
  })

  const pinia = createPinia()
  setActivePinia(pinia)
  useAuthStore().user = { id: 1, email: 'owner@example.com', created_at: '2026-03-15T00:00:00Z' }
  const router = createAppRouter(createMemoryHistory())
  await router.push('/profile')
  wrapper = mount(RouterView, { global: { plugins: [pinia, router] }, attachTo: document.body })
  await flushPromises()
  return get
}

beforeEach(() => {
  vi.restoreAllMocks()
  window.scrollTo = () => {}
})

afterEach(() => {
  wrapper.unmount()
  document.body.innerHTML = ''
})

describe('profile page', () => {
  it('shows the real profile from the server, with no sample labels', async () => {
    const get = await openProfile(SERVER_PROFILE)

    expect(get).toHaveBeenCalledWith('/api/profile')
    const text = wrapper.text()
    expect(wrapper.find('main h1').text()).toBe('Test Owner')
    expect(text).toContain('Silvassa, Dadra and Nagar Haveli')
    expect(text).toContain('owner@example.com')
    expect(text).toContain('A short bio for tests.')
    expect(text).toContain('Within 4 hours')
    expect(text).toContain('Busy: limited capacity')
    expect(text).toContain('Tailwind CSS')
    expect(text).not.toMatch(/sample/i)
    expect(document.title).toBe('Profile · LancerSky')
  })

  it('shows 00 for every stat and an empty Experience card', async () => {
    await openProfile(SERVER_PROFILE)

    const stats = wrapper.findAll('dl dd.text-4xl').map((item) => item.text())
    expect(stats).toEqual(['00', '00', '00', '00'])
    const card = wrapper.find('[aria-label="Experience"]')
    expect(card.text()).toContain('No primary experience selected yet.')
    // With none chosen there is no button or link in the card.
    expect(card.findAll('a, button')).toHaveLength(0)
  })

  it('counts the running and completed projects in the stats', async () => {
    const project = (status) => ({ status, tags: [], started: '2026-01-01' })
    await openProfile(SERVER_PROFILE, [project('progress'), project('progress'), project('live'), project('archived')])

    // Clients, Running, Completed, Connections: archived projects are in neither count.
    expect(wrapper.findAll('dl dd.text-4xl').map((item) => item.text())).toEqual(['00', '02', '01', '00'])
  })

  it('says so when no profile has been made yet', async () => {
    await openProfile('')

    // The whole page still shows, with placeholders where the profile would be.
    expect(wrapper.text()).toContain('No profile yet')
    expect(wrapper.find('main h1').text()).toBe('-')
    expect(wrapper.text()).toContain('owner@example.com')
    expect(wrapper.findAll('dl dd.text-4xl').map((item) => item.text())).toEqual([
      '00',
      '00',
      '00',
      '00',
    ])
    expect(wrapper.find('[aria-label="Bio"]').text()).toContain('Nothing to show yet.')
    expect(wrapper.find('[aria-label="Experience"]').text()).toContain(
      'No primary experience selected yet.',
    )
    expect(wrapper.text()).not.toMatch(/sample/i)
    const share = wrapper.find('[aria-label="Share profile: copy summary"]')
    expect(share.attributes('disabled')).toBeDefined()
  })

  it('offers to try again when the server cannot be reached', async () => {
    const get = await openProfile(new Error('Network Error'))

    expect(wrapper.text()).toContain('Could not load your profile')
    get.mockResolvedValue({ data: SERVER_PROFILE })
    await wrapper
      .findAll('button')
      .find((button) => button.text() === 'Try again')
      .trigger('click')
    await flushPromises()

    expect(wrapper.find('main h1').text()).toBe('Test Owner')
  })
})
