<script setup>
import { ref, computed } from 'vue'
import { RouterLink, useRoute } from 'vue-router'
import BandeauPage from '../components/BandeauPage.vue'
import ChampMotDePasse from '../components/ChampMotDePasse.vue'
import { envoyerVersApi } from '../services/api.js'

const route = useRoute()
const jeton = computed(() => String(route.query.token || '')) // le jeton arrive dans l'adresse du lien
const motDePasse = ref('')
const confirmation = ref('')
const enCours = ref(false)
const erreur = ref('')
const succes = ref('')

async function changer() {
  erreur.value = ''
  if (motDePasse.value.length < 12) { erreur.value = 'Le mot de passe doit contenir au moins 12 caractères.'; return }
  if (motDePasse.value !== confirmation.value) { erreur.value = 'Les mots de passe ne correspondent pas.'; return }
  enCours.value = true
  try {
    const resultat = await envoyerVersApi('auth', {
      action: 'reset', token: jeton.value, password: motDePasse.value, confirmPassword: confirmation.value,
    })
    succes.value = resultat.message
    motDePasse.value = ''
    confirmation.value = ''
  } catch (e) {
    erreur.value = e.message
  } finally {
    enCours.value = false
  }
}
</script>

<template>
  <section class="page-main">
    <div class="container page-content">
      <BandeauPage label="MON COMPTE" titre="Nouveau mot de passe" photo="/assets/photos/faq.jpg" cadrage="center 24%" />

      <div v-if="succes" role="status" class="succes">
        <p>{{ succes }}</p>
        <p><RouterLink to="/connexion" class="btn btn-primary">Se connecter</RouterLink></p>
      </div>

      <p v-else-if="!jeton" role="alert" class="erreur">
        Lien incomplet. <RouterLink to="/mot-de-passe-oublie">Faire une nouvelle demande</RouterLink>
      </p>

      <form v-else class="contact-form compte-form" @submit.prevent="changer">
        <ChampMotDePasse id="nouveau-mdp" v-model="motDePasse" label="Nouveau mot de passe (12 caractères minimum)" autocomplete="new-password" :minlength="12" />
        <ChampMotDePasse id="confirmation-mdp" v-model="confirmation" label="Confirmer le mot de passe" autocomplete="new-password" />
        <p v-if="erreur" role="alert" class="erreur full-width">{{ erreur }}</p>
        <div class="actions-form">
          <button class="btn btn-primary" type="submit" :disabled="enCours">
            {{ enCours ? 'Enregistrement…' : 'Changer mon mot de passe' }}
          </button>
        </div>
      </form>
    </div>
  </section>
</template>

<style scoped>
.succes .btn { padding: 12px 22px; min-height: 44px; text-decoration: none; }
</style>
