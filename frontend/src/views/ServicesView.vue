<script setup>
import { ref, onMounted } from 'vue'
import { RouterLink } from 'vue-router'

const services = ref([])
const erreur = ref('') // message si le chargement échoue

// fetch au chargement de la page (onMounted)
onMounted(async () => {
  try {
    const reponse = await fetch('/data/services.json')
    if (!reponse.ok) throw new Error('Erreur HTTP ' + reponse.status)
    services.value = await reponse.json()
  } catch (e) {
    erreur.value = 'Impossible de charger les services. Réessayez plus tard.'
  }
})
</script>

<template>
  <section class="page-main">
    <div class="container page-content">
      <span class="section-label">NOS SERVICES</span>
      <h1>Des soins pensés pour chaque animal</h1>
      <p v-if="erreur" role="alert" class="erreur">{{ erreur }}</p>
      <div class="info-grid">
        <article v-for="service in services" :key="service.id" class="info-card">
          <i :class="service.icone" aria-hidden="true"></i>
          <h2>{{ service.nom }}</h2>
          <p>{{ service.description }}</p>
        </article>
      </div>
      <div class="cta-row">
        <RouterLink to="/reservation" class="btn btn-primary">Réserver maintenant</RouterLink>
        <RouterLink to="/contact" class="btn btn-outline">Nous contacter</RouterLink>
      </div>
    </div>
  </section>
</template>
