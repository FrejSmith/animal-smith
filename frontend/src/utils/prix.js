// Calcul du prix INDICATIF affiché dans le formulaire.
// Le prix officiel est recalculé par l'API (api/reservation.php) à partir de la table tarifs.
// Fonction "pure" (mêmes entrées = même résultat) : facile à tester avec Vitest.
export function calculerPrix(tarif, jours) {
  if (!tarif) return 0
  const forfait = tarif.forfait === true || tarif.id === 'weekend' // le fichier JSON n'a pas le champ forfait
  if (forfait) return tarif.prix

  const n = Number(jours)
  if (!Number.isInteger(n) || n < 1 || n > 60) return 0 // mêmes règles que l'API
  return tarif.prix * n
}
