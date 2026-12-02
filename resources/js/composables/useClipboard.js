import { useToast } from './useToast'

/** Returns a function that copies text and tells the user whether it worked. */
export function useClipboard() {
  const toast = useToast()
  return async (text, message = 'Copied to clipboard') => {
    try {
      await navigator.clipboard.writeText(text)
      toast.success(message)
      return true
    } catch {
      toast.error('Could not copy. Select the text and copy it manually.')
      return false
    }
  }
}
