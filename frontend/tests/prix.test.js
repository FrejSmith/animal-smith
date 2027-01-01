import { describe, it, expect } from 'vitest'
import { calculerPrix } from '../src/utils/prix.js'

const standard = { id: 'standard', prix: 45, forfait: false }
const weekend = { id: 'weekend', prix: 90, forfait: true }

describe('calculerPrix', () => {
  it('multiplie le prix par le nombre de jours', () => {
    expect(calculerPrix(standard, 3)).toBe(135)
  })

  it('applique le forfait week-end quel que soit le nombre de jours', () => {
    expect(calculerPrix(weekend, 5)).toBe(90)
    expect(calculerPrix({ id: 'weekend', prix: 90 }, 1)).toBe(90) // format du fichier JSON
  })

  it('renvoie 0 pour un nombre de jours vide, négatif, décimal ou trop grand', () => {
    expect(calculerPrix(standard, '')).toBe(0)
    expect(calculerPrix(standard, -2)).toBe(0)
    expect(calculerPrix(standard, 2.5)).toBe(0)
    expect(calculerPrix(standard, 61)).toBe(0)
  })

  it('renvoie 0 si aucun tarif n’est trouvé', () => {
    expect(calculerPrix(undefined, 3)).toBe(0)
  })
})
