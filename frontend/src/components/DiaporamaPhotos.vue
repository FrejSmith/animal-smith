<script setup>
// Diaporama de l'accueil : les photos défilent en boucle, en fondu.
// Accessibilité (WCAG 2.2.2) : bouton Pause, arrêt au survol et au focus,
// et aucun défilement automatique si l'utilisateur a demandé moins d'animations.
import { ref, computed, onMounted, onBeforeUnmount } from 'vue'

const props = defineProps({
  photos: { type: Array, required: true }, // [{ src, alt, cadrage }]
  delai: { type: Number, default: 5000 },  // temps d'affichage d'une photo, en ms
})

const index = ref(0)
const enPause = ref(false)      // pause demandée avec le bouton
const survol = ref(false)       // souris ou focus clavier dans le diaporama
let minuteur = null

const moinsAnimations = typeof window !== 'undefined'
  && window.matchMedia('(prefers-reduced-motion: reduce)').matches

const defileAuto = computed(() => !enPause.value && !survol.value && !moinsAnimations)

function suivante() {
  index.value = (index.value + 1) % props.photos.length // % : on revient à 0 après la dernière
}
function precedente() {
  index.value = (index.value - 1 + props.photos.length) % props.photos.length
}
function aller(i) { index.value = i }

onMounted(() => {
  minuteur = setInterval(() => { if (defileAuto.value) suivante() }, props.delai)
})
onBeforeUnmount(() => clearInterval(minuteur)) // on arrête le minuteur en quittant la page
</script>

<template>
  <div
    class="diaporama"
    role="region"
    aria-roledescription="carrousel"
    aria-label="Photos d'animaux gardés"
    @mouseenter="survol = true"
    @mouseleave="survol = false"
    @focusin="survol = true"
    @focusout="survol = false"
  >
    <img
      v-for="(photo, i) in photos"
      :key="photo.src"
      :src="photo.src"
      :alt="i === index ? photo.alt : ''"
      :aria-hidden="i === index ? 'false' : 'true'"
      :class="['diaporama-photo', { active: i === index }]"
      :style="{ objectPosition: photo.cadrage || 'center' }"
      :loading="i === 0 ? 'eager' : 'lazy'"
    />

    <div class="diaporama-commandes">
      <button type="button" class="diaporama-btn" aria-label="Photo précédente" @click="precedente">
        <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
      </button>
      <button
        type="button"
        class="diaporama-btn"
        :aria-label="enPause ? 'Relancer le défilement' : 'Mettre le défilement en pause'"
        :aria-pressed="enPause ? 'true' : 'false'"
        @click="enPause = !enPause"
      >
        <i :class="enPause ? 'fa-solid fa-play' : 'fa-solid fa-pause'" aria-hidden="true"></i>
      </button>
      <button type="button" class="diaporama-btn" aria-label="Photo suivante" @click="suivante">
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
      </button>
      <div class="diaporama-points">
        <button
          v-for="(photo, i) in photos"
          :key="'point-' + photo.src"
          type="button"
          :class="['diaporama-point', { active: i === index }]"
          :aria-label="`Photo ${i + 1} sur ${photos.length}`"
          :aria-current="i === index ? 'true' : 'false'"
          @click="aller(i)"
        ></button>
      </div>
    </div>
    <!-- Annonce discrète pour les lecteurs d'écran, seulement quand on change de photo soi-même -->
    <p class="sr-only" aria-live="polite">{{ defileAuto ? '' : `Photo ${index + 1} sur ${photos.length} : ${photos[index].alt}` }}</p>
  </div>
</template>
