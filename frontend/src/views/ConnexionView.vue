<script setup>
import { ref } from 'vue'
import { RouterLink, useRouter } from 'vue-router'
import BandeauPage from '../components/BandeauPage.vue'
import ChampMotDePasse from '../components/ChampMotDePasse.vue'
import { envoyerVersApi } from '../services/api.js'

const email = ref('')
const motDePasse = ref('')
const enCours = ref(false)
const erreur = ref('')
const succes = ref('')
const router = useRouter()

async function connecter() {
  erreur.value = ''
  enCours.value = true
  try {
    // POST vers api/auth.php : le serveur vérifie le mot de passe haché et ouvre la session
    const resultat = await envoyerVersApi('auth', {
      action: 'login',
      email: email.value.trim(),
      password: motDePasse.value,
    })
    succes.value = resultat.message
    motDePasse.value = '' // on ne garde jamais le mot de passe en mémoire
    // La session est ouverte : le gardien va dans son espace, le client dans le sien
    router.push(resultat.role === 'gardien' ? '/espace-gardien' : '/mon-espace')
  } catch (e) {
    erreur.value = e.message === 'Réponse du serveur illisible.'
      ? "La connexion n'est pas encore disponible sur le site en ligne : l'API sera bientôt déployée."
      : e.message
  } finally {
    enCours.value = false
  }
}
</script>

<template>
  <section class="page-main">
    <div class="container page-content">
      <BandeauPage label="MON COMPTE" titre="Se connecter" photo="/assets/photos/accueil.jpg" cadrage="55% 60%" />

      <p v-if="succes" role="status" class="succes">{{ succes }}</p>

      <form v-else class="contact-form compte-form" @submit.prevent="connecter">
        <div class="form-group full-width">
          <label for="email">Adresse e-mail</label>
          <input id="email" v-model="email" type="email" autocomplete="email" required />
        </div>
        <ChampMotDePasse id="mot-de-passe" v-model="motDePasse" label="Mot de passe" autocomplete="current-password">
          <RouterLink to="/mot-de-passe-oublie" class="lien-oubli">Mot de passe oublié ?</RouterLink>
        </ChampMotDePasse>
        <p v-if="erreur" role="alert" class="erreur full-width">{{ erreur }}</p>
        <div class="actions-form">
          <button class="btn btn-primary" type="submit" :disabled="enCours">
            {{ enCours ? 'Connexion…' : 'Se connecter' }}
          </button>
        </div>
      </form>

      <p class="petit">Pas encore de compte ? <RouterLink to="/inscription">Créer un compte</RouterLink></p>
    </div>
  </section>
</template>

<style scoped>
.lien-oubli { display: inline-block; margin-top: 8px; font-size: 14px; color: var(--green-700); }
</style>
