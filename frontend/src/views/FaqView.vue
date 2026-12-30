<script setup>
import { ref } from 'vue'

const questions = [
  { q: 'Comment réserver une garde ?', r: 'Rendez-vous sur la page réservation, remplissez le formulaire et notre équipe vous répondra rapidement.' },
  { q: 'Quels animaux acceptez-vous ?', r: 'Nous accueillons les chiens, les chats et les lapins.' },
  { q: 'Recevrai-je des nouvelles pendant la garde ?', r: 'Oui, des photos et des mises à jour sont envoyées régulièrement selon votre formule.' },
]

const ouverte = ref(null) // index de la question ouverte

function basculer(index) {
  ouverte.value = ouverte.value === index ? null : index
}
</script>

<template>
  <section class="page-main">
    <div class="container page-content">
      <span class="section-label">FAQ</span>
      <h1>Questions fréquentes</h1>
      <div class="liste-faq">
        <div v-for="(item, index) in questions" :key="index" class="info-card">
          <h2>
            <!-- aria-expanded : le lecteur d'écran sait si la réponse est ouverte -->
            <button
              class="faq-question"
              type="button"
              :aria-expanded="ouverte === index ? 'true' : 'false'"
              :aria-controls="'reponse-' + index"
              @click="basculer(index)"
            >
              {{ item.q }}
              <i :class="ouverte === index ? 'fa-solid fa-minus' : 'fa-solid fa-plus'" aria-hidden="true"></i>
            </button>
          </h2>
          <p v-if="ouverte === index" :id="'reponse-' + index" class="faq-reponse">{{ item.r }}</p>
        </div>
      </div>
    </div>
  </section>
</template>
