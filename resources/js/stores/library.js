// The works shown in the Library. Frontend only for now: sample entries held in memory, so
// featuring, deleting, likes and comments last until the page is reloaded.
import { defineStore } from 'pinia'
import { computed, ref } from 'vue'

import { FEATURED_SAMPLE_IDS, SAMPLE_REACTIONS, WORK_SAMPLES } from '@/data/librarySamples'
import { addDays, toISODate } from '@/utils/dates'

export const FEATURED_MAX = 3

// A picked file lives in the page as a blob: address until it is let go.
export const release = (url) => url?.startsWith('blob:') && URL.revokeObjectURL(url)

let nextCommentId = 1
/** A comment or reply: { id, name, mine, date, text, liked, likes, replies }. */
const comment = ({ name = '', mine = false, daysAgo = 0, text, replies = [] }) => ({
  id: nextCommentId++,
  name,
  mine,
  date: addDays(toISODate(), -daysAgo),
  text,
  liked: false,
  likes: 0,
  replies: replies.map(comment),
})

const reactions = (id) => ({
  likes: SAMPLE_REACTIONS[id]?.likes ?? 0,
  liked: false,
  comments: (SAMPLE_REACTIONS[id]?.comments ?? []).map(comment),
})

export const useLibraryStore = defineStore('library', () => {
  const items = ref(WORK_SAMPLES.map((work) => ({ ...work, ...reactions(work.id) })))
  const featuredIds = ref([...FEATURED_SAMPLE_IDS])

  /** In the order they were marked. */
  const featured = computed(() =>
    featuredIds.value.map((id) => items.value.find((work) => work.id === id)).filter(Boolean),
  )

  const isFeatured = (id) => featuredIds.value.includes(id)

  /** Marks or unmarks a work. False when the limit is reached and nothing changed. */
  function toggleFeatured(id) {
    if (isFeatured(id)) {
      featuredIds.value = featuredIds.value.filter((entry) => entry !== id)
    } else if (featuredIds.value.length < FEATURED_MAX) {
      featuredIds.value = [...featuredIds.value, id]
    } else {
      return false
    }
    return true
  }

  // Ids are numbers here but strings in an address, so they are compared as text.
  const byId = (id) => items.value.find((work) => String(work.id) === String(id))

  /**
   * Add (no id) or change. `media` is what the form holds:
   * { url, isVideo, name, size, duration }. A new work is dated today and is not featured.
   */
  function save(id, { scope, type, title, tagline, media }) {
    const old = byId(id)
    const kept = old && media.url === (old.video || old.image)
    const file = kept
      ? {}
      : {
          image: media.isVideo ? '' : media.url,
          video: media.isVideo ? media.url : '',
          fileName: media.name,
          fileSize: media.size,
          duration: media.duration,
        }
    if (old && !kept) release(old.video || old.image)

    const work = {
      ...(old ?? {
        id: Math.max(0, ...items.value.map((entry) => entry.id)) + 1,
        date: toISODate(),
        likes: 0,
        liked: false,
        comments: [],
      }),
      ...file,
      scope,
      type,
      title,
      tagline,
    }
    items.value = old
      ? items.value.map((entry) => (entry.id === old.id ? work : entry))
      : [work, ...items.value]
    return work
  }

  function remove(id) {
    const gone = byId(id)
    release(gone?.video || gone?.image)
    items.value = items.value.filter((work) => work.id !== id)
    featuredIds.value = featuredIds.value.filter((entry) => entry !== id)
  }

  /** Likes or unlikes a work, a comment or a reply. */
  function toggleLike(entry) {
    entry.liked = !entry.liked
    entry.likes += entry.liked ? 1 : -1
  }

  /** The owner's comment, or their reply to `parent`. */
  function addComment(work, text, parent = null) {
    const entry = comment({ mine: true, text })
    if (parent) parent.replies.push(entry)
    else work.comments.unshift(entry)
  }

  return {
    items,
    featured,
    byId,
    isFeatured,
    toggleFeatured,
    save,
    remove,
    toggleLike,
    addComment,
  }
})
