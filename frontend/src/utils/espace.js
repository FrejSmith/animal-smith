// Petites fonctions pures de l'espace client (testées avec Vitest)

const STATUTS = {
  pending: 'En attente',
  confirmed: 'Confirmée',
  cancelled: 'Annulée',
  done: 'Terminée',
}

// Traduit le statut stocké en base (anglais) en libellé affiché au client
export function libelleStatut(statut) {
  return STATUTS[statut] || 'Inconnu'
}

// "2027-01-01 18:30:00" (MySQL) -> "1 janvier 2027 à 18:30"
export function formaterDate(dateSql) {
  if (!dateSql) return ''
  const d = new Date(dateSql.replace(' ', 'T'))
  if (Number.isNaN(d.getTime())) return ''
  const jour = d.toLocaleDateString('fr-FR', { day: 'numeric', month: 'long', year: 'numeric' })
  const heure = d.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' })
  return `${jour} à ${heure}`
}
