import { ref } from 'vue'

export const toasts = ref([])
let nextId = 0

function push(title, tone) {
  nextId += 1
  toasts.value = [...toasts.value.slice(-2), { id: nextId, title, tone }]
}

export const dismissToast = (id) => (toasts.value = toasts.value.filter((t) => t.id !== id))

export function useToast() {
  return {
    success: (title) => push(title, 'success'),
    error: (title) => push(title, 'danger'),
    info: (title) => push(title, 'primary'),
  }
}
