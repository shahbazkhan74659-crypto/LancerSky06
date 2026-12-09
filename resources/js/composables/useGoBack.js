// "Back" that returns to the page the owner came from, whichever it was. The router records
// the previous address (`history.state.back`); a page opened directly has none, so it falls
// back to the page it used to link to. `fallback` is { to, label }, `to` being a route location.
import { computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'

export function useGoBack(fallback) {
  const route = useRoute()
  const router = useRouter()

  // The page before this one, or null. The sign-in screen and this very page do not count.
  const previous = computed(() => {
    route.fullPath // the answer changes whenever this page does
    const back = router.options.history.state.back
    if (typeof back !== 'string') return null
    const target = router.resolve(back)
    if (target.name === 'login' || target.fullPath === route.fullPath) return null
    return target
  })

  const target = computed(() => previous.value ?? router.resolve(fallback.to))
  const label = computed(() => previous.value?.meta.label ?? fallback.label)

  function goBack() {
    if (previous.value) router.back()
    else router.push(fallback.to)
  }

  return { previous, target, label, goBack }
}
