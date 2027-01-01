<script setup>
import { ref } from 'vue'
import { RouterLink } from 'vue-router'
import BandeauPage from '../components/BandeauPage.vue'
import { envoyerVersApi } from '../services/api.js'

const email = ref('')
const enCours = ref(false)
const erreur = ref('')
const message = ref('')
const lienDev = ref('') // seulement en développement local (pas de serveur mail)

async function demander() {
  erreur.value = ''
  enCours.value = true
  try {
    const resultat = await envoyerVersApi('auth', { action: 'forgot', email: email.value.trim() })
    message.value = resultat.message // même message que le compte existe ou non
    if (resultat.lien_dev) {
      lienDev.value = resultat.lien_dev.replace(/^https?:\/\/[^/]+/, '') // garde le chemin pour le RouterLink
    }
  } catch (e) {
    erreur.value = e.message === 'Réponse du serveur illisible.'
      ? "Cette fonction n'est pas encore disponible sur le site en ligne : l'API sera bientôt déployée."
      : e.message
  } finally {
    enCours.value = false
  }
}
</script>

<template>
  <section class="page-main">
    <div class="container page-content">
      <BandeauPage label="MON COMPTE" titre="Mot de passe oublié" photo="/assets/photos/faq.jpg" cadrage="center 24%" />

      <div v-if="message" role="status" class="succes">
        <p>{{ message }}</p>
        <p v-if="lienDev" class="petit">
          Mode développement (pas d'e-mail en local) :
          <RouterLink :to="lienDev">ouvrir le lien de réinitialisation</RouterLink>
        </p>
      </div>

      <form v-else class="contact-form compte-form" @submit.prevent="demander">
        <p class="full-width">Indiquez l'adresse de votre compte : vous recevrez un lien pour choisir un nouveau mot de passe. Ce lien est valable 1 heure.</p>
        <div class="form-group full-width">
          <label for="email">Adresse e-mail</label>
          <input id="email" v-model="email" type="email" autocomplete="email" required />
        </div>
        <p v-if="erreur" role="alert" class="erreur full-width">{{ erreur }}</p>
        <div class="actions-form">
          <button class="btn btn-primary" type="submit" :disabled="enCours">
            {{ enCours ? 'Envoi…' : 'Recevoir le lien' }}
          </button>
        </div>
      </form>

      <p class="petit"><RouterLink to="/connexion">Retour à la connexion</RouterLink></p>
    </div>
  </section>
</template>
