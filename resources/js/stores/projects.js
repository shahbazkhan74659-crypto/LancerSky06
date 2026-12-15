// The owner's coding and web projects. Sample data in memory for now, so changes are lost on
// reload; the server calls will replace the bodies of these functions. A project has: id, title,
// type, status, summary, body (Markdown), tags, started, ended ('' while unfinished), cover, liveUrl, sourceUrl,
// likes, liked and featured (only one at a time).
import { defineStore } from 'pinia'
import { computed, ref } from 'vue'

import { projectSamples } from '@/data/projectSamples'

export const useProjectsStore = defineStore('projects', () => {
  const items = ref(projectSamples())

  const featured = computed(() => items.value.find((project) => project.featured))
  // Ids are numbers here but strings in an address, so they are compared as text.
  const byId = (id) => items.value.find((project) => String(project.id) === String(id))

  function setStatus(id, status) {
    const project = byId(id)
    if (project) project.status = status
  }

  /** Feature this project in place of any other, or unfeature it. */
  function toggleFeatured(id) {
    const wanted = !byId(id)?.featured
    for (const project of items.value) project.featured = wanted && project.id === id
  }

  function toggleLike(id) {
    const project = byId(id)
    if (!project) return
    project.liked = !project.liked
    project.likes += project.liked ? 1 : -1
  }

  function remove(id) {
    items.value = items.value.filter((project) => project.id !== id)
  }

  return { items, featured, byId, setStatus, toggleFeatured, toggleLike, remove }
})
