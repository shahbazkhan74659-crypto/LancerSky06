// Likes and comments of blog posts and Library works, read and saved on the server. A thread
// is named like 'post-3' or 'work-12' and holds { comments, status, likes, liked }. A comment
// is { id, body, mine, name, date, replies }. Projects have no server side yet, so their
// comments ('project-1') are sample ones kept in memory.
import { defineStore } from 'pinia'
import { ref } from 'vue'

import { projectComments } from '@/data/projectSamples'
import { errorInfo, http } from '@/lib/http'
import { useAuthStore } from '@/stores/auth'
import { toISODate } from '@/utils/dates'

/** Temporary: goes when projects are saved on the server. */
const isLocal = (key) => key.startsWith('project-')
const samplesFor = (key) => projectComments(Number(key.split('-')[1]))

/** 'work-12' as '/api/works/12'. */
function address(key) {
  const [kind, id] = key.split('-')
  return `/api/${kind}s/${id}`
}

/** A failed call in one shape, and a fresh CSRF cookie when the old one expired. */
async function failed(failure) {
  const error = errorInfo(failure)
  if (error.status === 419) await http.get('/api/me').catch(() => {})
  const message =
    error.status === 0
      ? 'The server could not be reached.'
      : error.status === 419
        ? 'Your session was refreshed. Please try again.'
        : error.status === 404
          ? 'That is no longer there.'
          : (Object.values(error.fieldErrors)[0] ?? error.message) ||
            'Something went wrong. Please try again.'
  return { ok: false, error: message }
}

export const useCommentsStore = defineStore('comments', () => {
  const threads = ref({})
  /** The account the stored threads belong to. */
  const loadedFor = ref(null)

  function thread(key) {
    threads.value[key] ??= { comments: [], status: 'idle', likes: 0, liked: false }
    return threads.value[key]
  }

  async function loadComments(key) {
    const { data } = await http.get(`${address(key)}/comments`)
    thread(key).comments = data
  }

  /** Never throws. What is already stored stays on screen while it refreshes. */
  async function load(key) {
    const userId = useAuthStore().user?.id ?? null
    if (loadedFor.value !== userId) threads.value = {}
    loadedFor.value = userId
    if (isLocal(key)) {
      if (thread(key).status === 'idle') {
        Object.assign(thread(key), { comments: samplesFor(key), status: 'ready' })
      }
      return
    }
    thread(key).status = 'loading'
    try {
      const [likes] = await Promise.all([http.get(`${address(key)}/likes`), loadComments(key)])
      Object.assign(thread(key), { likes: likes.data.likes, liked: likes.data.liked })
      thread(key).status = 'ready'
    } catch {
      thread(key).status = 'error'
    }
  }

  async function toggleLike(key) {
    try {
      const url = `${address(key)}/likes`
      const { data } = thread(key).liked ? await http.delete(url) : await http.post(url)
      Object.assign(thread(key), { likes: data.likes, liked: data.liked })
      return { ok: true }
    } catch (failure) {
      return failed(failure)
    }
  }

  /** The list is read again, so it is in the server's order. A failed reread is not a failed save. */
  const reread = (key) => loadComments(key).catch(() => (thread(key).status = 'error'))

  /** A comment, or a reply under the comment `parentId`. */
  async function add(key, body, parentId = null) {
    if (isLocal(key)) {
      const made = { id: Date.now(), body, mine: true, name: '', date: toISODate(), replies: [] }
      const parent = thread(key).comments.find((comment) => comment.id === parentId)
      if (parent) parent.replies.push(made)
      else thread(key).comments.unshift(made)
      return { ok: true }
    }
    try {
      await http.post(`${address(key)}/comments`, { body, parent_id: parentId })
    } catch (failure) {
      return failed(failure)
    }
    await reread(key)
    return { ok: true }
  }

  async function remove(key, id) {
    if (isLocal(key)) {
      thread(key).comments = thread(key).comments.filter((comment) => comment.id !== id)
      for (const comment of thread(key).comments) {
        comment.replies = comment.replies.filter((reply) => reply.id !== id)
      }
      return { ok: true }
    }
    try {
      await http.delete(`${address(key)}/comments/${id}`)
    } catch (failure) {
      // Already gone is as good as deleted.
      if (failure?.response?.status !== 404) return failed(failure)
    }
    await reread(key)
    return { ok: true }
  }

  /** A project's comments and replies, for the list; reads only, so it can be computed. */
  function localCount(key) {
    const comments = threads.value[key]?.comments ?? samplesFor(key)
    return comments.reduce((sum, comment) => sum + 1 + comment.replies.length, 0)
  }

  return { threads, load, toggleLike, add, remove, localCount }
})
