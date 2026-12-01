import { ref, watch } from 'vue'

const KEY = 'lancersky:theme'
const theme = ref(document.documentElement.classList.contains('dark') ? 'dark' : 'light')

watch(
  theme,
  (value) => {
    document.documentElement.classList.toggle('dark', value === 'dark')
    try {
      localStorage.setItem(KEY, value)
    } catch {
      /* storage blocked: the choice lasts for this visit */
    }
  },
  { flush: 'sync' },
)

export function useTheme() {
  const toggle = () => (theme.value = theme.value === 'dark' ? 'light' : 'dark')
  return { theme, toggle }
}
