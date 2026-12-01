// Shrinks the sign-in card so all of it is on screen, without scrolling.
// Desktop only (1024px and wider); smaller screens are left as they were.
import { onBeforeUnmount, onMounted, ref } from 'vue'

const DESKTOP = '(min-width: 1024px)'

/** The scale at which a card fits the space. Never more than 1: it is not enlarged. */
export function fitScale(cardWidth, cardHeight, availableWidth, availableHeight) {
  if (!cardWidth || !cardHeight || availableWidth <= 0 || availableHeight <= 0) return 1
  return Math.min(1, availableWidth / cardWidth, availableHeight / cardHeight)
}

/**
 * `stage` is the space the card may use, `card` the card itself. `shadow` is the
 * room its drop shadow needs on each side.
 */
export function useFitScale(stage, card, shadow = 8) {
  const scale = ref(1)
  let observer

  function update() {
    if (!stage.value || !card.value) return
    // offsetWidth and offsetHeight ignore the transform, so they are the natural size.
    scale.value = window.matchMedia?.(DESKTOP).matches
      ? fitScale(
          card.value.offsetWidth + shadow * 2,
          card.value.offsetHeight + shadow * 2,
          stage.value.clientWidth,
          stage.value.clientHeight,
        )
      : 1
  }

  onMounted(() => {
    // The card is watched too: an error message can make it taller.
    if (window.ResizeObserver) {
      observer = new ResizeObserver(update)
      observer.observe(stage.value)
      observer.observe(card.value)
    }
    window.addEventListener('resize', update)
    update()
  })

  onBeforeUnmount(() => {
    observer?.disconnect()
    window.removeEventListener('resize', update)
  })

  return scale
}
