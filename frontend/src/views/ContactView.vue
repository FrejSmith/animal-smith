<script setup>
import BandeauPage from '../components/BandeauPage.vue'
import { ref } from 'vue'
import { envoyerVersApi } from '../services/api.js'

const nom = ref('')
const email = ref('')
const message = ref('')
const envoye = ref(false)
const enCours = ref(false) // désactive le bouton pendant l'envoi
const erreur = ref('') // message si l'API refuse ou ne répond pas
const messageServeur = ref('') // confirmation renvoyée par l'API

async function envoyer() {
  erreur.value = ''
  enCours.value = true
  try {
    // POST vers api/contact.php (noms des champs attendus par l'API PHP)
    const resultat = await envoyerVersApi('contact', {
      name: nom.value.trim(),
      email: email.value.trim(),
      message: message.value.trim(),
    })
    messageServeur.value = resultat.message
    envoye.value = true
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
      <BandeauPage label="CONTACT" titre="Parlons de votre animal" photo="/assets/photos/contact.jpg" cadrage="center 30%" />
      <p v-if="envoye" role="status" class="succes">{{ messageServeur }}</p>
      <form v-else class="contact-form" @submit.prevent="envoyer">
        <div class="form-group">
          <label for="nom">Votre nom</label>
          <input id="nom" v-model="nom" required maxlength="150" autocomplete="name" />
        </div>
        <div class="form-group">
          <label for="email">Votre e-mail</label>
          <input id="email" v-model="email" type="email" required autocomplete="email" />
        </div>
        <div class="form-group full-width">
          <label for="message">Votre message</label>
          <textarea id="message" v-model="message" rows="5" required maxlength="5000"></textarea>
        </div>
        <p v-if="erreur" role="alert" class="erreur full-width">{{ erreur }}</p>
        <div class="actions-form">
          <button class="btn btn-primary" type="submit" :disabled="enCours">
            {{ enCours ? 'Envoi en cours…' : 'Envoyer le message' }}
          </button>
        </div>
      </form>
    </div>
  </section>
</template>
