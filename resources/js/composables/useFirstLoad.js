import { computed } from 'vue'

/**
 * True only for a page's first load: a store that has nothing yet and is still asking. Once data
 * is stored, or the load has failed, it is false, so a list that is shown again (kept alive, or
 * refreshing in the background) never flashes a skeleton, and a failed load shows its own error.
 *
 * @param status  () => the store's 'idle' | 'loading' | 'ready' | 'error'
 * @param hasData () => true when something is already stored
 */
export function useFirstLoad(status, hasData) {
  return computed(() => !hasData() && (status() === 'idle' || status() === 'loading'))
}
