// Vérification d'une photo AVANT l'envoi (confort pour le gardien).
// Le serveur refait la vérification : c'est lui qui a le dernier mot.
export const TYPES_PHOTO = ['image/jpeg', 'image/png', 'image/webp']
export const TAILLE_MAX_PHOTO = 2 * 1024 * 1024 // 2 Mo, comme l'API

// Renvoie '' si la photo est acceptable, sinon le message d'erreur à afficher
export function validerPhoto(fichier) {
  if (!fichier) return ''
  if (!TYPES_PHOTO.includes(fichier.type)) return 'Formats acceptés : JPEG, PNG ou WebP.'
  if (fichier.size > TAILLE_MAX_PHOTO) return 'La photo dépasse 2 Mo.'
  return ''
}
