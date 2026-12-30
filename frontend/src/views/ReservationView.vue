<script setup>
import { ref, computed, onMounted } from 'vue'
import { envoyerVersApi } from '../services/api.js'

const tarifs = ref([])
const nom = ref('')
const email = ref('')
const animal = ref('')
const typeAnimal = ref('chien')
const serviceId = ref('standard')
const jours = ref(1)
const notes = ref('')
const envoye = ref(false)
const erreur = ref('') // message si les tarifs ne se chargent pas
const erreurEnvoi = ref('') // message si l'API refuse ou ne répond pas
const enCours = ref(false) // désactive le bouton pendant l'envoi
const messageServeur = ref('') // message de confirmation renvoyé par l'API

onMounted(async () => {
  try {
    const reponse = await fetch('/data/tarifs.json')
    if (!reponse.ok) throw new Error('Erreur HTTP ' + reponse.status)
    tarifs.value = await reponse.json()
  } catch (e) {
    erreur.value = 'Impossible de charger les tarifs. Réessayez plus tard.'
  }
})

// Petit algorithme : le prix estimé se recalcule dès qu'une valeur change
const prixEstime = computed(() => {
  const tarif = tarifs.value.find((t) => t.id === serviceId.value)
  if (!tarif) return 0
  if (tarif.id === 'weekend') return tarif.prix // forfait
  if (!jours.value || jours.value < 1) return 0 // champ vide ou négatif
  return tarif.prix * jours.value // visite ou jour de garde
})

async function envoyer() {
  // Sécurité en plus du "required" du navigateur
  if (serviceId.value !== 'weekend' && (!jours.value || jours.value < 1)) return

  erreurEnvoi.value = ''
  enCours.value = true

  // Le service et le prix sont ajoutés aux notes : la table "reservations" n'a pas encore de colonnes pour eux
  const tarif = tarifs.value.find((t) => t.id === serviceId.value)
  const resume = `Service : ${tarif ? tarif.nom : serviceId.value}`
    + (serviceId.value !== 'weekend' ? ` - ${jours.value} jour(s)/visite(s)` : '')
    + ` - prix estimé : ${prixEstime.value} €`

  try {
    // POST vers api/reservation.php (noms des champs attendus par l'API PHP)
    const resultat = await envoyerVersApi('reservation', {
      name: nom.value.trim(),
      email: email.value.trim(),
      animal: animal.value.trim(),
      animal_type: typeAnimal.value,
      notes: notes.value.trim() ? `${resume}\n${notes.value.trim()}` : resume,
    })
    messageServeur.value = resultat.message
    envoye.value = true
  } catch (e) {
    erreurEnvoi.value = e.message
  } finally {
    enCours.value = false
  }
}
</script>

<template>
  <section class="page-main">
    <div class="container page-content">
      <span class="section-label">RÉSERVATION</span>
      <h1>Réserver une garde</h1>
      <p v-if="erreur" role="alert" class="erreur">{{ erreur }}</p>

      <div v-if="envoye" role="status" class="succes">
        <p>{{ messageServeur }}</p>
        <p>Prix estimé : {{ prixEstime }} €</p>
      </div>

      <form v-else class="contact-form" @submit.prevent="envoyer">
        <div class="form-group">
          <label for="nom">Votre nom</label>
          <input id="nom" v-model="nom" required autocomplete="name" />
        </div>
        <div class="form-group">
          <label for="email">E-mail</label>
          <input id="email" v-model="email" type="email" required autocomplete="email" />
        </div>
        <div class="form-group">
          <label for="animal">Nom de l'animal</label>
          <input id="animal" v-model="animal" required />
        </div>
        <div class="form-group">
          <label for="type">Type d'animal</label>
          <select id="type" v-model="typeAnimal">
            <option value="chien">Chien</option>
            <option value="chat">Chat</option>
            <option value="lapin">Lapin</option>
          </select>
        </div>
        <div class="form-group">
          <label for="service">Service</label>
          <select id="service" v-model="serviceId">
            <option v-for="t in tarifs" :key="t.id" :value="t.id">{{ t.nom }} ({{ t.prix }} € {{ t.unite }})</option>
          </select>
        </div>
        <div v-if="serviceId !== 'weekend'" class="form-group">
          <label for="jours">Nombre de jours / visites</label>
          <input id="jours" v-model.number="jours" type="number" min="1" required />
        </div>
        <div class="form-group full-width">
          <label for="notes">Informations utiles (facultatif)</label>
          <textarea id="notes" v-model="notes" rows="3"></textarea>
        </div>

        <!-- aria-live : le nouveau prix est annoncé par les lecteurs d'écran -->
        <p class="prix-estime" aria-live="polite">Prix estimé : {{ prixEstime }} €</p>
        <p v-if="erreurEnvoi" role="alert" class="erreur full-width">{{ erreurEnvoi }}</p>
        <div class="actions-form">
          <button class="btn btn-primary" type="submit" :disabled="enCours">
            {{ enCours ? 'Envoi en cours…' : 'Envoyer la demande' }}
          </button>
        </div>
      </form>
    </div>
  </section>
</template>
