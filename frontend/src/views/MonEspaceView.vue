<script setup>
// Espace client : mes informations, les nouvelles (photos) publiées par le gardien, mes réservations.
// Les données viennent de GET api/moi.php, qui s'appuie sur la session : chacun ne voit que ses animaux.
import { ref, onMounted } from 'vue'
import { RouterLink, useRouter } from 'vue-router'
import { lireDepuisApi, envoyerVersApi } from '../services/api.js'
import { libelleStatut, formaterDate } from '../utils/espace.js'

const router = useRouter()
const chargement = ref(true)
const erreur = ref('')
const utilisateur = ref(null)
const reservations = ref([])
const nouvelles = ref([])

onMounted(async () => {
  try {
    const resultat = await lireDepuisApi('moi')
    if (resultat.statut === 401) {
      router.replace('/connexion') // pas connecté : on envoie vers la page de connexion
      return
    }
    if (!resultat.success) throw new Error(resultat.message)
    // Un gardien n'a pas d'animaux à suivre : « Mon compte » l'emmène dans son espace gardien
    if (resultat.utilisateur.role === 'gardien') {
      router.replace('/espace-gardien')
      return
    }
    utilisateur.value = resultat.utilisateur
    reservations.value = resultat.reservations
    nouvelles.value = resultat.nouvelles
  } catch (e) {
    erreur.value = e.message === 'Réponse du serveur illisible.'
      ? "L'espace client n'est pas encore disponible sur le site en ligne : l'API sera bientôt déployée."
      : e.message
  } finally {
    chargement.value = false
  }
})

async function deconnecter() {
  try { await envoyerVersApi('auth', { action: 'logout' }) } catch { /* session déjà fermée */ }
  router.push('/')
}
</script>

<template>
  <section class="page-main">
    <div class="container page-content">
      <p v-if="chargement" role="status">Chargement de votre espace…</p>
      <p v-else-if="erreur" role="alert" class="erreur">{{ erreur }}</p>

      <template v-else-if="utilisateur">
        <header class="espace-entete">
          <div>
            <span class="section-label">MON ESPACE</span>
            <h1>Bonjour {{ utilisateur.name }}</h1>
            <p class="petit">{{ utilisateur.email }} · inscrit depuis le {{ formaterDate(utilisateur.created_at) }}</p>
          </div>
          <div class="espace-actions">
            <RouterLink to="/reservation" class="btn btn-primary">Réserver une garde</RouterLink>
            <button type="button" class="btn btn-outline" @click="deconnecter">Se déconnecter</button>
          </div>
        </header>

        <h2>Nouvelles de mes animaux</h2>
        <p v-if="nouvelles.length === 0" class="vide">
          Pas encore de nouvelles. Pendant une garde, votre gardien publie ici des photos et des messages :
          vous suivez votre animal à distance.
        </p>
        <ul v-else class="fil-nouvelles">
          <li v-for="n in nouvelles" :key="n.id" class="nouvelle">
            <img v-if="n.photo_url" :src="n.photo_url" :alt="`Photo de ${n.animal} envoyée par le gardien`" loading="lazy" />
            <div class="nouvelle-texte">
              <p class="nouvelle-animal">{{ n.animal }}</p>
              <p>{{ n.message }}</p>
              <p class="petit"><time :datetime="n.created_at">{{ formaterDate(n.created_at) }}</time></p>
            </div>
          </li>
        </ul>

        <h2>Mes réservations</h2>
        <p v-if="reservations.length === 0" class="vide">
          Aucune réservation pour l'instant. <RouterLink to="/reservation">Réserver une garde</RouterLink>
        </p>
        <div v-else class="tableau-defilant">
          <table class="tableau-resa">
            <caption class="sr-only">Mes réservations</caption>
            <thead>
              <tr><th scope="col">Animal</th><th scope="col">Service</th><th scope="col">Prix</th><th scope="col">Statut</th><th scope="col">Demandée le</th></tr>
            </thead>
            <tbody>
              <tr v-for="r in reservations" :key="r.id">
                <td>{{ r.animal }}</td>
                <td>{{ r.service || '—' }}<span v-if="r.nb_jours"> ({{ r.nb_jours }} j)</span></td>
                <td>{{ r.prix_total !== null ? `${Number(r.prix_total)} €` : '—' }}</td>
                <td><span :class="['statut', `statut-${r.status}`]">{{ libelleStatut(r.status) }}</span></td>
                <td>{{ formaterDate(r.created_at) }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </template>
    </div>
  </section>
</template>

<style scoped>
.espace-actions .btn { padding: 12px 22px; min-height: 44px; text-decoration: none; }
.espace-entete { display: flex; justify-content: space-between; align-items: flex-end; gap: 20px; flex-wrap: wrap; margin-bottom: 36px; text-align: left; }
.espace-entete h1 { margin: 8px 0 4px; }
.espace-actions { display: flex; gap: 12px; flex-wrap: wrap; }
h2 { text-align: left; margin: 32px 0 16px; }
.vide { text-align: left; padding: 20px; border-radius: 16px; background: var(--surface-2); }
.fil-nouvelles { list-style: none; padding: 0; margin: 0; display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 20px; }
.nouvelle { background: #fff; border: 1px solid #e6e2d8; border-radius: 16px; overflow: hidden; text-align: left; }
.nouvelle img { display: block; width: 100%; height: 200px; object-fit: cover; }
.nouvelle-texte { padding: 14px 16px; }
.nouvelle-texte p { margin: 0 0 6px; }
.nouvelle-animal { font-weight: 700; color: var(--green-700); }
.tableau-defilant { overflow-x: auto; }
.tableau-resa { width: 100%; border-collapse: collapse; text-align: left; background: #fff; border-radius: 16px; overflow: hidden; }
.tableau-resa th, .tableau-resa td { padding: 12px 14px; border-bottom: 1px solid #eee9df; }
.tableau-resa th { background: var(--surface-2); font-size: 14px; }
.statut { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 13px; font-weight: 700; }
.statut-confirmed { background: #e3f0e8; color: #1f4230; }
.statut-pending { background: #fbf1d9; color: #5c4510; }
.statut-cancelled { background: #f6e1e1; color: #7a1f1f; }
.statut-done { background: #e8ecea; color: #2f3a34; }
</style>
