// A page about one record (a project, a post, a lead …) opens at once and shows a skeleton while
// the list that holds the record loads. Once loaded it either shows the real page or sends the
// owner back to the list, exactly as the old router wait did: an unknown id, or a list that
// could not be loaded, goes back to the list (an edit form that could not find its record would
// otherwise save a new one). The real views are untouched: they only ever mount with a record.
import { computed, defineComponent, h, ref, watchEffect } from 'vue'
import { useRouter } from 'vue-router'

import PageSkeleton from '@/components/skeletons/PageSkeleton.vue'
import { useCommentsStore } from '@/stores/comments'

/**
 * @param View       the real page component
 * @param options.store     () => the Pinia store that holds the records
 * @param options.may       (props, store) => true when the page may open (the record exists)
 * @param options.fallback  the route name to go back to
 * @param options.skeleton  'detail' or 'form'
 * @param options.strip    true when the real page has the thin top strip (PageStrip)
 * @param options.label     what a screen reader hears while loading
 * @param options.thread    (props) => the likes and comments thread key (like 'work-12') of a
 *                          page that shows them; the skeleton stays until that has loaded too
 * @param options.openOnError  open the page even when the list could not be loaded
 */
export function gated(View, { store, may, fallback, skeleton, label, strip = false, thread = null, openOnError = false }) {
  return defineComponent({
    name: `Gated${View.name ?? 'View'}`,
    inheritAttrs: false,
    setup(_, { attrs }) {
      const router = useRouter()
      const records = store()
      // The list is always asked again, so a record changed elsewhere is not shown stale; what is
      // already stored shows meanwhile, without a skeleton.
      const checked = ref(false)
      const feedback = useCommentsStore()
      records.load().then(async () => {
        // A page with likes and comments waits for them too, so the whole page appears at once.
        if (thread && may(attrs, records)) await feedback.load(thread(attrs))
        checked.value = true
      })

      const open = computed(() =>
        checked.value && records.status === 'error' && openOnError ? true : may(attrs, records),
      )
      watchEffect(() => {
        if (checked.value && !open.value) router.replace({ name: fallback })
      })

      return () => {
        if (open.value) return h(View, attrs)
        // The whole main area, strip to bottom; the header and footer are not part of it.
        return h(PageSkeleton, { label, strip, body: skeleton })
      }
    },
  })
}
