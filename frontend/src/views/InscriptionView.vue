<script setup>
import { ref, computed } from 'vue'
import { RouterLink, useRouter } from 'vue-router'
import BandeauPage from '../components/BandeauPage.vue'
import ChampMotDePasse from '../components/ChampMotDePasse.vue'
import { envoyerVersApi } from '../services/api.js'

const nom = ref('')
const email = ref('')
const motDePasse = ref('')
const confirmation = ref('')
const enCours = ref(false)
const erreur = ref('')
const succes = ref('')
const router = useRouter()

// Mêmes règles que l'API : 12 caractères minimum, et les deux saisies identiques
const motDePasseTropCourt = computed(() => motDePasse.value.length > 0 && motDePasse.value.length < 12)
const differents = computed(() => confirmation.value.length > 0 && confirmation.value !== motDePasse.value)

async function inscrire() {
  erreur.value = ''
  if (motDePasse.value.length < 12 || motDePasse.value !== confirmation.value) return
  enCours.value = true
  try {
    const resultat = await envoyerVersApi('auth', {
      action: 'register',
      name: nom.value.trim(),
      email: email.value.trim(),
      password: motDePasse.value,
      confirmPassword: confirmation.value,
    })
    succes.value = resultat.message
    motDePasse.value = ''
    confirmation.value = ''
    router.push('/mon-espace') // l'inscription ouvre la session : direction l'espace client
  } catch (e) {
    erreur.value = e.message === 'Réponse du serveur illisible.'
      ? "L'inscription n'est pas encore disponible sur le site en ligne : l'API sera bientôt déployée."
      : e.message
  } finally {
    enCours.value = false
  }
}
</script>

<template>
  <section class="page-main">
    <div class="container page-content">
      <BandeauPage label="MON COMPTE" titre="Créer un compte" photo="/assets/photos/contact.jpg" />

      <p v-if="succes" role="status" class="succes">{{ succes }}</p>

      <form v-else class="contact-form compte-form" @submit.prevent="inscrire">
        <div class="form-group full-width">
          <label for="nom">Nom</label>
          <input id="nom" v-model="nom" type="text" autocomplete="name" required />
        </div>
        <div class="form-group full-width">
          <label for="email">Adresse e-mail</label>
          <input id="email" v-model="email" type="email" autocomplete="email" required />
        </div>
        <ChampMotDePasse
          id="mot-de-passe" v-model="motDePasse" label="Mot de passe (12 caractères minimum)"
          autocomplete="new-password" :minlength="12" aide="aide-mdp"
        >
          <small id="aide-mdp" :class="{ 'texte-erreur': motDePasseTropCourt }" aria-live="polite">
            {{ motDePasseTropCourt ? `Encore ${12 - motDePasse.length} caractère(s)` : 'Une phrase facile à retenir fonctionne bien.' }}
          </small>
        </ChampMotDePasse>
        <ChampMotDePasse
          id="confirmation" v-model="confirmation" label="Confirmer le mot de passe"
          autocomplete="new-password" aide="aide-confirmation"
        >
          <small id="aide-confirmation" class="texte-erreur" aria-live="polite">
            {{ differents ? 'Les deux mots de passe sont différents.' : '' }}
          </small>
        </ChampMotDePasse>
        <p v-if="erreur" role="alert" class="erreur full-width">{{ erreur }}</p>
        <div class="actions-form">
          <button class="btn btn-primary" type="submit" :disabled="enCours">
            {{ enCours ? 'Création…' : 'Créer mon compte' }}
          </button>
        </div>
      </form>

      <p class="petit">Déjà inscrit ? <RouterLink to="/connexion">Se connecter</RouterLink></p>
    </div>
  </section>
</template>
