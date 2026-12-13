// A clock that follows the server. The server says what time it is once; the browser counts
// from there, and asks again every ten minutes and when the tab is looked at again. Until it
// answers, or if it cannot be reached, the device's own time and zone are used.
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'

import { http } from '@/lib/http'

const RESYNC_MS = 10 * 60 * 1000

export function useServerClock() {
  let offset = 0 // server time minus device time, in milliseconds
  const time = ref(Date.now())
  const zone = ref('') // '' is the device's own
  const label = ref('Device time')

  const tick = () => (time.value = Date.now() + offset)

  async function sync() {
    const asked = Date.now()
    try {
      const { data } = await http.get('/api/clock')
      if (typeof data?.now !== 'number') return
      // The answer is about half a round trip old when it arrives.
      offset = data.now - (asked + Date.now()) / 2
      zone.value = data.timezone
      label.value = data.label
      tick()
    } catch {
      // keep counting with what is already known
    }
  }

  const onVisible = () => document.visibilityState === 'visible' && sync()
  let ticking
  let resyncing
  onMounted(() => {
    sync()
    ticking = setInterval(tick, 1000)
    resyncing = setInterval(sync, RESYNC_MS)
    document.addEventListener('visibilitychange', onVisible)
  })
  onBeforeUnmount(() => {
    clearInterval(ticking)
    clearInterval(resyncing)
    document.removeEventListener('visibilitychange', onVisible)
  })

  const format = (locale, options) =>
    new Intl.DateTimeFormat(locale, { ...options, timeZone: zone.value || undefined }).format(
      time.value,
    )

  /** The calendar day as YYYY-MM-DD. */
  const date = computed(() =>
    format('en-CA', { year: 'numeric', month: '2-digit', day: '2-digit' }),
  )
  /** 24-hour time, '14:30:21'. */
  const clock = computed(() =>
    format('en-GB', { hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23' }),
  )

  return { date, clock, label }
}
