// The service propositions of the Services page. Kept in memory with sample data until the
// backend exists, so a refresh starts again; the methods are the ones the page needs.
import { defineStore } from 'pinia'
import { ref } from 'vue'

import { sampleServices } from '@/data/sample'

export const useServicesStore = defineStore('services', () => {
  const items = ref(sampleServices())

  const byId = (id) => items.value.find((item) => item.id === id)

  /** One more time this proposition was copied to send. */
  function markUsed(id) {
    const item = byId(id)
    if (item) item.uses = (item.uses ?? 0) + 1
  }

  /** A new service goes to the end of the list. Returns its id. */
  function add(data) {
    const id = `svc-${Date.now().toString(36)}`
    items.value.push({ ...data, id, uses: 0 })
    return id
  }

  function update(id, data) {
    const item = byId(id)
    if (item) Object.assign(item, data)
  }

  function remove(id) {
    items.value = items.value.filter((item) => item.id !== id)
  }

  return { items, byId, add, update, markUsed, remove }
})
