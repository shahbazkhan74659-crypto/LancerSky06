// The blog posts. There is no backend yet: they live in memory, start as the sample posts and
// go back to them when the page is reloaded.
import { defineStore } from 'pinia'
import { computed, ref } from 'vue'

import { samplePosts } from '@/data/sample'

export const usePostsStore = defineStore('posts', () => {
  const items = ref(samplePosts.map((post) => ({ ...post, tags: [...post.tags] })))

  /** Newest first, by post date. */
  const sorted = computed(() => [...items.value].sort((a, b) => b.date.localeCompare(a.date)))

  // Ids are numbers here but text in an address, so they are compared as text.
  const byId = (id) => items.value.find((post) => String(post.id) === String(id))

  function add(data) {
    const id = Math.max(0, ...items.value.map((post) => post.id)) + 1
    const post = { ...data, id, updatedAt: new Date().toISOString() }
    items.value.push(post)
    return post
  }

  function update(id, data) {
    const post = byId(id)
    Object.assign(post, data, { updatedAt: new Date().toISOString() })
    return post
  }

  function remove(id) {
    items.value = items.value.filter((post) => String(post.id) !== String(id))
  }

  return { items, sorted, byId, add, update, remove }
})
