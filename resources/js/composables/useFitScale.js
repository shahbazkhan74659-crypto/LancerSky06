// Shrinks the sign-in card so all of it is on screen, without scrolling.
// Desktop only (1024px and wider); smaller screens are left as they were.
import { onBeforeUnmount, onMounted, ref } from 'vue'

const DESKTOP = '(min-width: 1024px)'

/** The scale at which a card fits the space. Never more than 1: it is not enlarged. */
export function fitScale(cardWidth, cardHeight, availableWidth, availableHeight) {
  if (!cardWidth || !cardHeight || availableWidth <= 0 || availableHeight <= 0) return 1
  return Math.min(1, availableWidth / cardWidth, availableHeight / cardHeight)
}

// The sign-in card's natural size and the room around it on desktop (AuthLayout).
export const CARD_WIDTH = 1120
export const CARD_HEIGHT = 680
export const CARD_SHADOW = 8
const STAGE_SIDE_GUTTERS = 176 // inset-x-22 on both sides
const STAGE_VERTICAL_GUTTERS = 24 // inset-y-3 on both sides

/**
 * The scale the sign-in card gets in a window of this size. Signed-in pages use
 * the same number, so their parts are the same size as the sign-in card's.
 */
export function loginScale(windowWidth, windowHeight) {
  if (windowWidth < 1024) return 1
  return fitScale(
    CARD_WIDTH + CARD_SHADOW * 2,
    CARD_HEIGHT + CARD_SHADOW * 2,
    windowWidth - STAGE_SIDE_GUTTERS,
    windowHeight - STAGE_VERTICAL_GUTTERS,
  )
}

/**
 * `stage` is the space the card may use, `card` the card itself. `shadow` is the
 * room its drop shadow needs on each side.
 */
export function useFitScale(stage, card, shadow = CARD_SHADOW) {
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
