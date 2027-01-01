import { describe, it, expect } from 'vitest'
import { validerPhoto } from '../src/utils/photo.js'

describe('validerPhoto', () => {
  it('accepte une photo JPEG de moins de 2 Mo', () => {
    expect(validerPhoto({ type: 'image/jpeg', size: 500_000 })).toBe('')
  })
  it('refuse un fichier qui n\'est pas une image', () => {
    expect(validerPhoto({ type: 'application/x-php', size: 100 })).toBe('Formats acceptés : JPEG, PNG ou WebP.')
  })
  it('refuse une photo de plus de 2 Mo', () => {
    expect(validerPhoto({ type: 'image/png', size: 3 * 1024 * 1024 })).toBe('La photo dépasse 2 Mo.')
  })
})
