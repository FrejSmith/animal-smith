<script setup>
import BandeauPage from '../components/BandeauPage.vue'
import { ref, computed, onMounted } from 'vue'
import GardienCard from '../components/GardienCard.vue'
import { filtrerGardiens } from '../utils/gardiens.js'

const gardiens = ref([])
const erreur = ref('') // message si le chargement échoue
const filtre = ref('tous') // lié au select avec v-model

onMounted(async () => {
  try {
    const reponse = await fetch('/data/gardiens.json')
    if (!reponse.ok) throw new Error('Erreur HTTP ' + reponse.status)
    gardiens.value = await reponse.json()
  } catch (e) {
    erreur.value = 'Impossible de charger les gardiens. Réessayez plus tard.'
  }
})

// liste filtrée : se recalcule toute seule quand "filtre" change
const gardiensAffiches = computed(() => filtrerGardiens(gardiens.value, filtre.value))
</script>

<template>
  <section class="page-main">
    <div class="container page-content">
      <BandeauPage label="NOS GARDIENS" titre="Nos gardiens" photo="/assets/photos/gardiens.jpg" cadrage="center 38%" />
      <p v-if="erreur" role="alert" class="erreur">{{ erreur }}</p>
      <div class="form-group filtre">
        <label for="filtre">Type d'animal</label>
        <select id="filtre" v-model="filtre">
          <option value="tous">Tous</option>
          <option value="chien">Chien</option>
          <option value="chat">Chat</option>
          <option value="lapin">Lapin</option>
        </select>
      </div>

      <p v-if="!erreur && gardiensAffiches.length === 0">Aucun gardien pour ce type d'animal.</p>
      <div class="info-grid">
        <GardienCard v-for="g in gardiensAffiches" :key="g.id" :gardien="g" />
      </div>
    </div>
  </section>
</template>
