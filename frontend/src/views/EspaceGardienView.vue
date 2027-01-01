<script setup>
// Espace gardien : ses gardes en cours, et pour chacune un formulaire « message + photo ».
// Chaque nouvelle publiée apparaît aussitôt dans l'espace du propriétaire (table nouvelles).
import { ref, reactive, onMounted, onBeforeUnmount } from 'vue'
import { useRouter } from 'vue-router'
import { lireDepuisApi, envoyerFichierVersApi, envoyerVersApi } from '../services/api.js'
import { validerPhoto } from '../utils/photo.js'
import { formaterDate } from '../utils/espace.js'

const router = useRouter()
const chargement = ref(true)
const erreur = ref('')
const gardes = ref([])
const nouvelles = ref([])
// Un brouillon par garde : { message, fichier, apercu, erreur, succes, enCours }
const brouillons = reactive({})

async function charger() {
  const resultat = await lireDepuisApi('gardien')
  if (resultat.statut === 401) { router.replace('/connexion'); return }
  if (!resultat.success) throw new Error(resultat.message)
  gardes.value = resultat.gardes
  nouvelles.value = resultat.nouvelles
  for (const g of resultat.gardes) {
    if (!brouillons[g.id]) brouillons[g.id] = { message: '', fichier: null, apercu: '', erreur: '', succes: '', enCours: false }
  }
}

onMounted(async () => {
  try { await charger() } catch (e) {
    erreur.value = e.message === 'Réponse du serveur illisible.'
      ? "L'espace gardien n'est pas encore disponible sur le site en ligne : l'API sera bientôt déployée."
      : e.message
  } finally { chargement.value = false }
})

function choisirPhoto(id, evenement) {
  const b = brouillons[id]
  if (b.apercu) URL.revokeObjectURL(b.apercu) // libère l'ancien aperçu
  const fichier = evenement.target.files[0] || null
  b.erreur = validerPhoto(fichier)
  b.fichier = b.erreur ? null : fichier
  b.apercu = b.fichier ? URL.createObjectURL(b.fichier) : ''
  if (b.erreur) evenement.target.value = ''
}

async function publier(id) {
  const b = brouillons[id]
  b.erreur = ''; b.succes = ''
  if (!b.message.trim()) { b.erreur = 'Écrivez un message pour le propriétaire.'; return }
  const donnees = new FormData()
  donnees.append('reservation_id', String(id))
  donnees.append('message', b.message.trim())
  if (b.fichier) donnees.append('photo', b.fichier)
  b.enCours = true
  try {
    const resultat = await envoyerFichierVersApi('gardien', donnees)
    b.succes = resultat.message
    b.message = ''; b.fichier = null
    if (b.apercu) { URL.revokeObjectURL(b.apercu); b.apercu = '' }
    await charger() // la nouvelle apparaît dans la liste
  } catch (e) {
    b.erreur = e.message
  } finally {
    b.enCours = false
  }
}

async function deconnecter() {
  try { await envoyerVersApi('auth', { action: 'logout' }) } catch { /* session déjà fermée */ }
  router.push('/')
}

onBeforeUnmount(() => {
  Object.values(brouillons).forEach((b) => b.apercu && URL.revokeObjectURL(b.apercu))
})
</script>

<template>
  <section class="page-main">
    <div class="container page-content">
      <header class="gardien-entete">
        <span class="section-label">ESPACE GARDIEN</span>
        <h1>Mes gardes en cours</h1>
        <p class="petit">Publiez des nouvelles et des photos : le propriétaire les voit aussitôt dans son espace.</p>
        <button type="button" class="btn btn-outline bouton-deco" @click="deconnecter">Se déconnecter</button>
      </header>

      <p v-if="chargement" role="status">Chargement…</p>
      <p v-else-if="erreur" role="alert" class="erreur">{{ erreur }}</p>

      <template v-else>
        <p v-if="gardes.length === 0" class="vide">Aucune garde en cours pour le moment.</p>

        <article v-for="g in gardes" :key="g.id" class="garde">
          <h2>{{ g.animal }} <span class="petit">({{ g.animal_type || 'animal' }})</span></h2>
          <p class="petit">Propriétaire : {{ g.client || 'visiteur' }} · {{ g.service || 'Garde' }}<span v-if="g.nb_jours"> · {{ g.nb_jours }} jour(s)</span></p>

          <form class="form-nouvelle" @submit.prevent="publier(g.id)">
            <div class="form-group">
              <label :for="`message-${g.id}`">Message pour le propriétaire</label>
              <textarea
                :id="`message-${g.id}`" v-model="brouillons[g.id].message" rows="3" maxlength="1000" required
                :aria-describedby="`compteur-${g.id}`"
              ></textarea>
              <small :id="`compteur-${g.id}`" class="petit">{{ brouillons[g.id].message.length }} / 1000</small>
            </div>
            <div class="form-group">
              <label :for="`photo-${g.id}`">Photo (facultative : JPEG, PNG ou WebP, 2 Mo maximum)</label>
              <input :id="`photo-${g.id}`" type="file" accept="image/jpeg,image/png,image/webp" @change="choisirPhoto(g.id, $event)" />
              <img v-if="brouillons[g.id].apercu" :src="brouillons[g.id].apercu" alt="Aperçu de la photo choisie" class="apercu" />
            </div>
            <p v-if="brouillons[g.id].erreur" role="alert" class="erreur">{{ brouillons[g.id].erreur }}</p>
            <p v-if="brouillons[g.id].succes" role="status" class="succes">{{ brouillons[g.id].succes }}</p>
            <button class="btn btn-primary" type="submit" :disabled="brouillons[g.id].enCours">
              {{ brouillons[g.id].enCours ? 'Publication…' : 'Publier la nouvelle' }}
            </button>
          </form>
        </article>

        <h2 class="titre-publiees">Dernières nouvelles publiées</h2>
        <p v-if="nouvelles.length === 0" class="vide">Vous n'avez encore rien publié.</p>
        <ul v-else class="fil-nouvelles">
          <li v-for="n in nouvelles" :key="n.id" class="nouvelle">
            <img v-if="n.photo_url" :src="n.photo_url" :alt="`Photo de ${n.animal}`" loading="lazy" />
            <div class="nouvelle-texte">
              <p class="nouvelle-animal">{{ n.animal }}</p>
              <p>{{ n.message }}</p>
              <p class="petit"><time :datetime="n.created_at">{{ formaterDate(n.created_at) }}</time></p>
            </div>
          </li>
        </ul>
      </template>
    </div>
  </section>
</template>

<style scoped>
.bouton-deco { margin-top: 12px; padding: 12px 22px; min-height: 44px; }
.form-nouvelle .btn { justify-self: start; padding: 12px 22px; min-height: 44px; }
.gardien-entete { text-align: left; margin-bottom: 28px; }
.gardien-entete h1 { margin: 8px 0 4px; }
.garde { background: #fff; border: 1px solid #e6e2d8; border-radius: 16px; padding: 20px 22px; margin-bottom: 20px; text-align: left; }
.garde h2 { margin: 0 0 4px; }
.form-nouvelle { display: grid; gap: 14px; margin-top: 14px; }
.form-nouvelle textarea, .form-nouvelle input[type='file'] { width: 100%; }
.apercu { display: block; margin-top: 10px; max-width: 240px; border-radius: 12px; }
.vide { text-align: left; padding: 20px; border-radius: 16px; background: var(--surface-2); }
.titre-publiees { text-align: left; margin: 36px 0 16px; }
.fil-nouvelles { list-style: none; padding: 0; margin: 0; display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 20px; }
.nouvelle { background: #fff; border: 1px solid #e6e2d8; border-radius: 16px; overflow: hidden; text-align: left; }
.nouvelle img { display: block; width: 100%; height: 200px; object-fit: cover; }
.nouvelle-texte { padding: 14px 16px; }
.nouvelle-texte p { margin: 0 0 6px; }
.nouvelle-animal { font-weight: 700; color: var(--green-700); }
</style>
