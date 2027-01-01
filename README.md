# Animal Smith – projet fil rouge CDA (ADRAR Pôle Numérique)

Plateforme de réservation de garde d'animaux (chiens, chats, lapins).

## Architecture

```
ANIMALSMITH/
├── frontend/          Front-end Vue 3 + Vue Router + Vite (le site présenté)
│   └── src/services/api.js   appels à l'API PHP (fetch)
├── api/               Back-end : API PHP (PDO, requêtes préparées, sessions)
│   ├── config.php     connexion BDD, CORS, réponses JSON, cookie de session sécurisé
│   ├── reservation.php  POST : enregistre une réservation
│   ├── contact.php      POST : enregistre un message de contact
│   └── auth.php         inscription, connexion, connexion admin, déconnexion
├── database/schema.sql   création de la base et des tables MySQL
├── *.php              premier prototype en PHP (pages, espace client, admin)
├── Dockerfile, docker-compose.yml   PHP 8.2 + Apache, MySQL 8, phpMyAdmin
```

Le front Vue envoie ses formulaires (réservation, contact) à l'API PHP en JSON.
Les pages services, tarifs et gardiens lisent encore `frontend/public/data/*.json`.

## Base de données

- `database/schema.sql` : création complète (base neuve).
- `database/migrations/001_prix_reservation.sql` puis `002_tables_uml.sql` : à exécuter une fois,
  dans l'ordre, sur une base déjà créée avant ces changements (phpMyAdmin > SQL).
- `database/mcd_mocodo.txt` : le MCD au format Mocodo (à coller sur mocodo.net).
- Les prix sont dans la table `tarifs` : l'API recalcule le prix de chaque réservation côté serveur.

## Lancer le projet en local

1. **Back-end** (dans le dossier `ANIMALSMITH`) :
   ```bash
   docker compose up -d --build
   ```
   - API et prototype PHP : http://localhost:8000
   - phpMyAdmin : http://localhost:8080
2. **Front-end** (dans un deuxième terminal) :
   ```bash
   cd frontend
   npm install
   npm run dev
   ```
   - Site Vue : http://localhost:5173
   - Vite transmet les appels `/api/...` au serveur PHP (proxy dans `vite.config.js`).

## Vérifier que le front et l'API communiquent

1. Ouvrir http://localhost:5173/reservation, remplir le formulaire, envoyer.
2. Le message de confirmation vient de l'API PHP.
3. Ouvrir phpMyAdmin → base `animal_smith` → table `reservations` : la ligne est enregistrée.

## Tests et intégration continue

- Tests unitaires du front (Vitest) : `cd frontend && npm install && npm test`
  - `tests/prix.test.js` : calcul du prix indicatif (jours, forfait, valeurs invalides)
  - `tests/gardiens.test.js` : filtre des gardiens par espèce
- CI GitHub Actions (`.github/workflows/ci.yml`) : à chaque push ou pull request sur main/develop,
  tests + build du front et vérification de la syntaxe PHP.

## Sécurité en place

- Requêtes préparées PDO (injection SQL) ; échappement `htmlspecialchars` et `{{ }}` de Vue (XSS).
- Mots de passe hachés (`password_hash`), 12 caractères minimum.
- Cookie de session `HttpOnly` + `SameSite=Lax` ; `session_regenerate_id` après connexion.
- CORS limité à l'adresse du front (`FRONT_URL`), plus de `*`.
- Validation côté serveur (e-mail, longueurs, liste blanche des espèces).
- Aucun détail d'erreur technique renvoyé au navigateur (`error_log` à la place).

## Compte admin de démonstration

Le script `database/schema.sql` crée un compte admin de test. **Changez son mot de passe**
avant toute mise en ligne et ne l'écrivez jamais dans le code ou dans une page.

## Déploiement

- Front : Vercel (dossier `frontend`, build `npm run build`, sortie `dist`),
  avec la variable `VITE_API_URL` = adresse de l'API.
- API + base : hébergeur PHP/MySQL ou serveur avec Docker, variables d'environnement
  `DB_*` et `FRONT_URL` = adresse du site Vercel.
