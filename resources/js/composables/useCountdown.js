import { computed, onBeforeUnmount, ref, toValue } from 'vue'

/** Seconds remaining until a timestamp (ms). Updates every half second. */
export function useCountdown(target) {
  const now = ref(Date.now())
  const timer = setInterval(() => (now.value = Date.now()), 500)
  onBeforeUnmount(() => clearInterval(timer))

  const seconds = computed(() =>
    Math.max(0, Math.ceil(((toValue(target) ?? 0) - now.value) / 1000)),
  )
  const clock = computed(
    () => `${Math.floor(seconds.value / 60)}:${String(seconds.value % 60).padStart(2, '0')}`,
  )
  return { seconds, clock }
}
