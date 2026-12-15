// The owner's coding and web projects. Sample data in memory for now, so changes are lost on
// reload; the server calls will replace the bodies of these functions. A project has: id, title,
// type, status, summary, body (Markdown), tags, started, ended ('' while unfinished), cover, liveUrl, sourceUrl,
// likes, liked and featured (only one at a time).
import { defineStore } from 'pinia'
import { computed, ref } from 'vue'

import { projectSamples } from '@/data/projectSamples'
import { toISODate } from '@/utils/dates'

export const useProjectsStore = defineStore('projects', () => {
  const items = ref(projectSamples())

  const featured = computed(() => items.value.find((project) => project.featured))
  // Ids are numbers here but strings in an address, so they are compared as text.
  const byId = (id) => items.value.find((project) => String(project.id) === String(id))

  // Not reused after a delete, so a new project never picks up an old one's comments.
  let lastId = Math.max(0, ...items.value.map((project) => project.id))

  /** An unfinished project has no end date; a finished one gets today's when it has none. */
  function setStatus(id, status) {
    const project = byId(id)
    if (!project) return
    project.status = status
    if (status === 'progress') project.ended = ''
    else if (!project.ended) {
      const today = toISODate()
      project.ended = today < project.started ? project.started : today
    }
  }

  /** Add (no id) or change. Returns the project's id. */
  function save(id, data) {
    let project = id ? byId(id) : undefined
    if (project) Object.assign(project, data)
    else {
      items.value.unshift({ likes: 0, liked: false, ...data, id: ++lastId })
      project = items.value[0]
    }
    if (project.featured) {
      for (const other of items.value) other.featured = other.id === project.id
    }
    return project.id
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

  return { items, featured, byId, save, setStatus, toggleFeatured, toggleLike, remove }
})
