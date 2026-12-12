import { LIMITS } from '@/data/constants'

export const IMAGE_TYPES = ['image/jpeg', 'image/png']

/** An empty message when the file is acceptable, otherwise the reason it is not. */
export function validateFile(file, types) {
  if (!types.includes(file.type)) {
    const names = types.map((type) => type.split('/')[1].toUpperCase().replace('JPEG', 'JPG'))
    return `Use a ${names.join(' or ')} file.`
  }
  return file.size > LIMITS.fileBytes ? 'The file must be 2 MB or smaller.' : ''
}

/** Downscale an image to a small JPEG data URL, for showing a preview in the browser. */
export async function imageToDataUrl(file, maxWidth = 1200, maxHeight = maxWidth) {
  const bitmap = await createImageBitmap(file)
  const scale = Math.min(1, maxWidth / bitmap.width, maxHeight / bitmap.height)
  const canvas = document.createElement('canvas')
  canvas.width = Math.max(1, Math.round(bitmap.width * scale))
  canvas.height = Math.max(1, Math.round(bitmap.height * scale))
  const context = canvas.getContext('2d')
  context.fillStyle = '#ffffff'
  context.fillRect(0, 0, canvas.width, canvas.height)
  context.drawImage(bitmap, 0, 0, canvas.width, canvas.height)
  bitmap.close()
  return canvas.toDataURL('image/jpeg', 0.82)
}

/** Saves text from the browser as a file. */
export function downloadText(name, text, type = 'text/plain') {
  const url = URL.createObjectURL(new Blob([text], { type }))
  const link = document.createElement('a')
  link.href = url
  link.download = name
  link.click()
  URL.revokeObjectURL(url)
}
