// For a list page that AppLayout keeps alive while the owner is in its section. When the owner
// comes back to it, it reloads its records (so a change made on a record's page shows at once)
// and puts its scrolling boxes back where they were: a box loses its position while the page is
// kept out of sight.
import { getCurrentInstance, nextTick, onActivated } from 'vue'
import { onBeforeRouteLeave } from 'vue-router'

const SCROLLING_BOXES = '.scroll-area, .scroll-area-x, .overflow-auto, .overflow-x-auto, .overflow-y-auto'

/** `refresh` reloads what the page shows. The first load is the page's own, at its start. */
export function useKeptList(refresh) {
  const page = getCurrentInstance()
  let positions = []
  let firstTime = true

  // Read before the page leaves: once it is kept out of sight the boxes report 0.
  onBeforeRouteLeave(() => {
    positions = [...(page.proxy.$el.querySelectorAll?.(SCROLLING_BOXES) ?? [])].map((box) => [
      box,
      box.scrollTop,
      box.scrollLeft,
    ])
  })

  onActivated(async () => {
    if (firstTime) {
      firstTime = false
      return
    }
    refresh()
    await nextTick()
    for (const [box, top, left] of positions) {
      if (box.isConnected) {
        box.scrollTop = top
        box.scrollLeft = left
      }
    }
  })
}
