import { describe, it, expect } from 'vitest'
import { filtrerGardiens } from '../src/utils/gardiens.js'

const gardiens = [
  { id: 1, nom: 'Léa', animaux: ['chien'] },
  { id: 2, nom: 'Hugo', animaux: ['chat'] },
  { id: 3, nom: 'Inès', animaux: ['lapin', 'chat'] },
]

describe('filtrerGardiens', () => {
  it('renvoie tous les gardiens avec le filtre "tous"', () => {
    expect(filtrerGardiens(gardiens, 'tous')).toHaveLength(3)
  })

  it('garde seulement les gardiens qui acceptent l’espèce', () => {
    expect(filtrerGardiens(gardiens, 'chat').map((g) => g.nom)).toEqual(['Hugo', 'Inès'])
  })

  it('renvoie une liste vide si personne n’accepte l’espèce', () => {
    expect(filtrerGardiens(gardiens, 'poisson')).toEqual([])
  })
})
