import { createPinia, setActivePinia } from 'pinia'
import { beforeEach, describe, expect, it, vi } from 'vitest'
import { createMemoryHistory } from 'vue-router'

import { http } from '@/lib/http'
import { createAppRouter } from '@/router'
import { useAuthStore } from '@/stores/auth'
import { useServicesStore } from '@/stores/services'

const service = (id, extra = {}) => ({
  id,
  title: `Service ${id}`,
  summary: 'Summary',
  tags: ['Tag'],
  description: 'Description',
  points: ['1', '2', '3', '4'],
  solution: '',
  hook: '',
  pitch: 'Pitch',
  uses: 0,
  ...extra,
})

function refused(status, data = {}) {
  return Object.assign(new Error('refused'), { response: { status, data, headers: {} } })
}

beforeEach(() => {
  vi.restoreAllMocks()
  setActivePinia(createPinia())
  useAuthStore().user = { id: 1, email: 'owner@example.com' }
})

describe('the services store', () => {
  it('loads the services in the order the server sends them', async () => {
    vi.spyOn(http, 'get').mockResolvedValue({ data: [service(2), service(5)] })
    const store = useServicesStore()

    await store.load()

    expect(store.status).toBe('ready')
    expect(store.items.map((item) => item.id)).toEqual([2, 5])
  })

  it('finds a service by an id written as text, as an address gives it', async () => {
    vi.spyOn(http, 'get').mockResolvedValue({ data: [service(2), service(5)] })
    const store = useServicesStore()
    await store.load()

    expect(store.byId('5').title).toBe('Service 5')
    expect(store.byId(5).title).toBe('Service 5')
    expect(store.byId('9')).toBeUndefined()
    expect(store.indexOf('5')).toBe(1)
    expect(store.indexOf('9')).toBe(-1)
  })

  it('says so when the list cannot be loaded and keeps what it had', async () => {
    const get = vi.spyOn(http, 'get').mockResolvedValueOnce({ data: [service(1)] })
    const store = useServicesStore()
    await store.load()
    get.mockRejectedValue(new Error('offline'))

    await store.load()

    expect(store.status).toBe('error')
    expect(store.items).toHaveLength(1)
  })

  it('adds a created service to the end and replaces a changed one in place', async () => {
    vi.spyOn(http, 'get').mockResolvedValue({ data: [service(1), service(2)] })
    const store = useServicesStore()
    await store.load()
    vi.spyOn(http, 'post').mockResolvedValue({ data: service(3) })
    vi.spyOn(http, 'put').mockResolvedValue({ data: service(1, { title: 'Renamed' }) })

    expect(await store.save(null, {})).toEqual({ ok: true, id: 3 })
    expect(await store.save('1', {})).toEqual({ ok: true, id: 1 })

    expect(store.items.map((item) => item.id)).toEqual([1, 2, 3])
    expect(store.byId(1).title).toBe('Renamed')
  })

  it('gives the server refusals by field name, one message per field', async () => {
    const store = useServicesStore()
    vi.spyOn(http, 'post').mockRejectedValue(
      refused(422, {
        message: 'Invalid',
        errors: {
          title: ['Enter a title.'],
          'tags.1': ['The same tag is listed twice.', 'Another'],
          points: ['Add at least 4 key points.'],
        },
      }),
    )

    const result = await store.save(null, {})

    expect(result.ok).toBe(false)
    expect(result.status).toBe(422)
    expect(result.fieldErrors).toEqual({
      title: 'Enter a title.',
      tags: 'The same tag is listed twice.',
      points: 'Add at least 4 key points.',
    })
    expect(store.items).toHaveLength(0)
  })

  it('reports a server that cannot be reached', async () => {
    const store = useServicesStore()
    vi.spyOn(http, 'post').mockRejectedValue(new Error('network'))

    const result = await store.save(null, {})

    expect(result).toMatchObject({ ok: false, status: 0, error: 'The server could not be reached.' })
  })

  it('removes a service, and treats one already gone as removed', async () => {
    vi.spyOn(http, 'get').mockResolvedValue({ data: [service(1), service(2)] })
    const store = useServicesStore()
    await store.load()
    const remove = vi.spyOn(http, 'delete').mockResolvedValueOnce({})

    expect(await store.remove('1')).toEqual({ ok: true })
    remove.mockRejectedValueOnce(refused(404))
    expect(await store.remove(2)).toEqual({ ok: true })

    expect(store.items).toHaveLength(0)
  })

  it('keeps a service the server refused to delete', async () => {
    vi.spyOn(http, 'get').mockResolvedValue({ data: [service(1)] })
    const store = useServicesStore()
    await store.load()
    vi.spyOn(http, 'delete').mockRejectedValue(refused(500, { message: 'Broken' }))

    const result = await store.remove(1)

    expect(result).toMatchObject({ ok: false, error: 'Broken' })
    expect(store.items).toHaveLength(1)
  })

  it('takes the copy count from the server, not by adding one itself', async () => {
    vi.spyOn(http, 'get').mockResolvedValue({ data: [service(1, { uses: 4 })] })
    const store = useServicesStore()
    await store.load()
    const post = vi.spyOn(http, 'post').mockResolvedValue({ data: service(1, { uses: 7 }) })

    expect(await store.markUsed('1')).toEqual({ ok: true })

    expect(post).toHaveBeenCalledWith('/api/services/1/use')
    expect(store.byId(1).uses).toBe(7)
  })

  it('forgets another account\'s services', async () => {
    const get = vi.spyOn(http, 'get').mockResolvedValue({ data: [service(1)] })
    const store = useServicesStore()
    await store.load()
    useAuthStore().user = { id: 2, email: 'other@example.com' }
    get.mockRejectedValue(new Error('offline'))

    await store.load()

    expect(store.items).toHaveLength(0)
  })
})

describe('opening a service address', () => {
  async function open(path, answer) {
    const pinia = createPinia()
    setActivePinia(pinia)
    useAuthStore().user = { id: 1, email: 'owner@example.com' }
    const get = vi.spyOn(http, 'get')
    if (answer instanceof Error) get.mockRejectedValue(answer)
    else get.mockResolvedValue({ data: answer })
    const router = createAppRouter(createMemoryHistory())
    await router.push(path)
    return router.currentRoute.value
  }

  it('opens a service that exists', async () => {
    const route = await open('/services/2', [service(2)])
    expect(route.name).toBe('service-detail')
  })

  it('sends an unknown id to the list', async () => {
    const route = await open('/services/9', [service(2)])
    expect(route.name).toBe('services')
  })

  it('sends an edit address to the list when the services cannot be loaded', async () => {
    const route = await open('/services/2/edit', new Error('offline'))
    expect(route.name).toBe('services')
  })
})
