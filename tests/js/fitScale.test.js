import { describe, expect, it } from 'vitest'

import { fitScale } from '@/composables/useFitScale'

describe('fitScale', () => {
  it('leaves the card at its natural size when there is room', () => {
    expect(fitScale(1136, 696, 1872, 1000)).toBe(1)
  })

  it('shrinks to whichever side is tighter', () => {
    expect(fitScale(1000, 600, 1200, 450)).toBe(0.75)
    expect(fitScale(1000, 600, 800, 900)).toBe(0.8)
  })

  it('does nothing when there is nothing to measure', () => {
    expect(fitScale(0, 0, 800, 600)).toBe(1)
    expect(fitScale(1000, 600, 0, 600)).toBe(1)
  })
})
