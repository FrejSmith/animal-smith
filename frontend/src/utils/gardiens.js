// Filtre des gardiens par espèce acceptée ("tous" = pas de filtre).
export function filtrerGardiens(gardiens, espece) {
  if (espece === 'tous') return gardiens
  return gardiens.filter((g) => g.animaux.includes(espece))
}
