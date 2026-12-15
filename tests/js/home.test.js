import { flushPromises, mount } from '@vue/test-utils'
import { createPinia, setActivePinia } from 'pinia'
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest'
import { createMemoryHistory, RouterView } from 'vue-router'

import { http } from '@/lib/http'
import { createAppRouter } from '@/router'
import { useAuthStore } from '@/stores/auth'
import { useProfileStore } from '@/stores/profile'

let wrapper

const lead = (id, status, followUp = null) => ({
  id,
  code: `LD-00${id}`,
  name: `Lead ${id}`,
  category: 'Retail',
  city: 'Naroli',
  status,
  priority: false,
  followUp,
  followUpNote: '',
})

async function openHome() {
  vi.spyOn(http, 'get').mockResolvedValue({
    data: [lead(1, 'contacted', '2000-01-01'), lead(2, 'won'), lead(3, 'new', '2999-01-01')],
  })
  const pinia = createPinia()
  setActivePinia(pinia)
  useAuthStore().user = { id: 1, email: 'owner@example.com' }
  useProfileStore().profile = { name: 'Test Owner', city: 'Silvassa', state: 'Dadra and Nagar Haveli' }
  const router = createAppRouter(createMemoryHistory())
  await router.push('/')
  wrapper = mount(RouterView, { global: { plugins: [pinia, router] }, attachTo: document.body })
  await flushPromises()
  return router
}

const button = (text) => wrapper.findAll('button').find((item) => item.text() === text)

beforeEach(() => {
  vi.restoreAllMocks()
  window.scrollTo = () => {}
})

afterEach(() => {
  wrapper.unmount()
  document.body.innerHTML = ''
})

describe('home page', () => {
  it('shows the page inside the shell', async () => {
    await openHome()

    expect(wrapper.find('header').exists()).toBe(true)
    expect(wrapper.find('main h1').text()).toBe(`Welcome back, Test Owner`)
    expect(wrapper.find('footer').text()).toContain('We keep business contact information only')
    expect(wrapper.find('[aria-label="Primary"] [aria-current="page"]').text()).toBe('Home')
    expect(document.title).toBe('Home · LancerSky')
  })

  it('counts the leads from the server', async () => {
    await openHome()

    const totals = wrapper.find('[aria-label="Lead totals"]').findAll('.text-5xl')
    expect(totals.map((total) => total.text())).toEqual(['02', '01', '00'])
    expect(wrapper.text()).toContain('2 follow-ups scheduled')
    expect(wrapper.text()).toContain('1 overdue')
    expect(wrapper.text()).toContain('Current Clients')
    expect(wrapper.text()).toContain('My running projects')
    expect(wrapper.findAll('[aria-label="Running projects"] li')).toHaveLength(5)
  })

  it('does not navigate from links to pages that are not built', async () => {
    const router = await openHome()

    for (const label of ['Terms of Service']) {
      await button(label).trigger('click')
    }
    await flushPromises()

    expect(router.currentRoute.value.path).toBe('/')
    // Every real link on the page leads to a built page (Home, Experience, Services, Library, and the Clients
    // list, board, form and case files) or skips to the content.
    const targets = wrapper.findAll('a').map((link) => link.attributes('href'))
    expect([...new Set(targets)].sort()).toEqual([
      '#content',
      '/',
      '/blog',
      '/blog/new',
      '/experience',
      '/experience/new',
      '/leads',
      '/leads/1',
      '/leads/2',
      '/leads/3',
      '/leads/new',
      '/leads?view=board',
      '/library',
      '/library/new',
      '/projects',
      '/services',
    ])
  })

  it('shows the signed-in email in the account menu and logs out', async () => {
    await openHome()
    const post = vi.spyOn(http, 'post').mockResolvedValue({ data: '' })

    await wrapper
      .find('[aria-label="Account menu"]')
      .trigger('keydown', { key: 'Enter' })
    await flushPromises()

    const menu = document.querySelector('[role="menu"]')
    expect(menu.textContent).toContain('owner@example.com')
    const logOut = [...menu.querySelectorAll('[role="menuitem"]')].find((item) =>
      item.textContent.includes('Log out'),
    )
    logOut.click()
    await flushPromises()

    expect(post).toHaveBeenCalledWith('/api/auth/logout')
    expect(useAuthStore().isSignedIn).toBe(false)
  })
})
