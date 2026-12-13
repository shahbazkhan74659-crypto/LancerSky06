// The comments shown on blog posts and Library works. Frontend only for now: each thread is
// kept in memory, starting with whatever samples the page gives it, and is gone after a reload.
import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useCommentsStore = defineStore('comments', () => {
  /** Lists of comments by thread, e.g. 'post-3' or 'work-12'. Newest first. */
  const threads = ref({})
  let nextId = 1

  /** Begin a thread with these comments, once. */
  function start(thread, samples = []) {
    threads.value[thread] ??= JSON.parse(JSON.stringify(samples))
  }

  /** A comment, or a reply under `parent`. `mine` marks the owner's. */
  function add(thread, { name, body, mine }, parent = null) {
    const entry = { id: `new-${nextId++}`, name, body, mine, daysAgo: 0, replies: [] }
    if (parent) parent.replies.push(entry)
    else threads.value[thread].unshift(entry)
  }

  return { threads, start, add }
})
