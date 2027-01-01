import { describe, it, expect } from 'vitest'
import { libelleStatut, formaterDate } from '../src/utils/espace.js'

describe('libelleStatut', () => {
  it('traduit les statuts connus', () => {
    expect(libelleStatut('confirmed')).toBe('Confirmée')
    expect(libelleStatut('pending')).toBe('En attente')
  })
  it('affiche « Inconnu » pour un statut inattendu', () => {
    expect(libelleStatut('piraté')).toBe('Inconnu')
  })
})

describe('formaterDate', () => {
  it('formate une date MySQL en français', () => {
    expect(formaterDate('2027-01-01 18:30:00')).toBe('1 janvier 2027 à 18:30')
  })
  it('renvoie une chaîne vide si la date est absente ou invalide', () => {
    expect(formaterDate(null)).toBe('')
    expect(formaterDate('pas une date')).toBe('')
  })
})
