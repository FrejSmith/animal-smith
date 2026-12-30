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
