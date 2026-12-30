# Animal Smith (projet fil rouge, ADRAR)

Plateforme de réservation de garde d'animaux. Version front-end : **Vue 3 + Vite**.

## Stack technique (et pourquoi)
- **HTML / CSS** : structure et style des pages (CSS accessible : contrastes, focus visible, cibles de 44 px).
- **JavaScript** : logique (calcul du prix estimé, filtres).
- **Vue.js 3 + Vue Router** : une page par route, composants réutilisables (`GardienCard`), `v-model`, `v-if`, `v-for`, `computed`.
- **Fetch API** : les données (services, tarifs, gardiens) sont chargées avec `fetch` dans `onMounted`.
- **Vite** : outil de développement et de build.
- **Hébergement : Vercel**, déploiement automatique à chaque `git push` (`vercel.json` pour le routeur).

## Lancer
Démarrer d'abord l'API (`docker compose up -d` dans le dossier parent), puis :
```bash
npm install
npm run dev
```

## Déployer
Dépôt GitHub, puis import sur vercel.com (build `npm run build`, sortie `dist`).

## Limites actuelles et suite
- Les données sont dans `public/data/*.json` (gardiens = exemples).
- Les formulaires (contact, réservation) sont envoyés à l'API PHP du dossier parent (`../api`), voir le README principal.
