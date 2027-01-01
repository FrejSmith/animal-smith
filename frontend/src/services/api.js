// Service d'appel à l'API PHP : une seule fonction réutilisée par tous les formulaires.
// En développement, VITE_API_URL est vide : on appelle /api/... et Vite transmet à PHP.
// En production, VITE_API_URL contient l'adresse de l'API (ex. https://api.mon-site.fr).
const BASE_URL = import.meta.env.VITE_API_URL || ''

export async function envoyerVersApi(fichier, donnees) {
  const reponse = await fetch(`${BASE_URL}/api/${fichier}.php`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    credentials: 'include', // envoie le cookie de session si l'utilisateur est connecté
    body: JSON.stringify(donnees),
  })

  // L'API répond toujours en JSON : { success, message }
  let resultat = {}
  try {
    resultat = await reponse.json()
  } catch {
    throw new Error('Réponse du serveur illisible.')
  }

  if (!reponse.ok || !resultat.success) {
    throw new Error(resultat.message || 'Une erreur est survenue.')
  }

  return resultat
}

// Grille tarifaire : la source officielle est la table "tarifs" de la base, via l'API.
// Si l'API ne répond pas (site vitrine en ligne sans serveur PHP), on affiche le fichier JSON.
// Dans tous les cas, le prix final est recalculé par le serveur au moment de la réservation.
export async function chargerTarifs() {
  try {
    const reponse = await fetch(`${BASE_URL}/api/tarifs.php`)
    const resultat = await reponse.json()
    if (!reponse.ok || !resultat.success) throw new Error()
    return resultat.tarifs
  } catch {
    const secours = await fetch('/data/tarifs.json')
    if (!secours.ok) throw new Error('Erreur HTTP ' + secours.status)
    return await secours.json()
  }
}

// Lecture (GET) d'une route de l'API avec le cookie de session, ex. lireDepuisApi('moi')
// Renvoie aussi le code HTTP : 401 = l'utilisateur n'est pas connecté.
export async function lireDepuisApi(fichier) {
  const reponse = await fetch(`${BASE_URL}/api/${fichier}.php`, { credentials: 'include' })
  let resultat = {}
  try {
    resultat = await reponse.json()
  } catch {
    throw new Error('Réponse du serveur illisible.')
  }
  return { statut: reponse.status, ...resultat }
}

// Envoi d'un formulaire avec fichier (multipart), ex. la photo publiée par le gardien.
// On ne fixe PAS le Content-Type : le navigateur l'écrit lui-même avec la bonne « boundary ».
export async function envoyerFichierVersApi(fichier, formData) {
  const reponse = await fetch(`${BASE_URL}/api/${fichier}.php`, {
    method: 'POST',
    credentials: 'include',
    body: formData,
  })
  let resultat = {}
  try {
    resultat = await reponse.json()
  } catch {
    throw new Error('Réponse du serveur illisible.')
  }
  if (!reponse.ok || !resultat.success) {
    throw new Error(resultat.message || 'Une erreur est survenue.')
  }
  return resultat
}
