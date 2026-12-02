// The scale the sign-in card has in this window, kept up to date as it is resized.
import { onBeforeUnmount, onMounted, ref } from 'vue'

import { loginScale } from '@/composables/useFitScale'

export function useLoginScale() {
  const scale = ref(1)

  function update() {
    scale.value = loginScale(window.innerWidth, window.innerHeight)
  }

  onMounted(() => {
    window.addEventListener('resize', update)
    update()
  })
  onBeforeUnmount(() => window.removeEventListener('resize', update))

  return scale
}
