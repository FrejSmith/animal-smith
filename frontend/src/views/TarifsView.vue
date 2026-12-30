<script setup>
import { ref, onMounted } from 'vue'
import { RouterLink } from 'vue-router'

const tarifs = ref([])
const erreur = ref('') // message si le chargement échoue

onMounted(async () => {
  try {
    const reponse = await fetch('/data/tarifs.json')
    if (!reponse.ok) throw new Error('Erreur HTTP ' + reponse.status)
    tarifs.value = await reponse.json()
  } catch (e) {
    erreur.value = 'Impossible de charger les tarifs. Réessayez plus tard.'
  }
})
</script>

<template>
  <section class="page-main">
    <div class="container page-content pricing-wrap">
      <span class="section-label">NOS TARIFS</span>
      <h1>Des prix clairs et transparents</h1>
      <p v-if="erreur" role="alert" class="erreur">{{ erreur }}</p>
      <div class="pricing-grid">
        <!-- La garde standard est mise en avant (classe "featured" de la maquette) -->
        <article v-for="tarif in tarifs" :key="tarif.id" class="price-card" :class="{ featured: tarif.id === 'standard' }">
          <h2 class="tarif-nom">{{ tarif.nom }}</h2>
          <p class="price">{{ tarif.prix }} € <span class="petit">{{ tarif.unite }}</span></p>
          <p>{{ tarif.description }}</p>
        </article>
      </div>
      <div class="cta-row">
        <RouterLink to="/reservation" class="btn btn-primary">Demander un devis</RouterLink>
      </div>
    </div>
  </section>
</template>

<style scoped>
.tarif-nom { font-size: 20px; margin-bottom: 12px; }
</style>
