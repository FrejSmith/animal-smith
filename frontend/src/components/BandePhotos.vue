<script setup>
// Bande de photos qui défile en continu, juste avant le footer (sur toutes les pages).
// Accessibilité (WCAG 2.2.2) : bouton Pause, arrêt au survol et au clavier,
// et aucune animation si l'utilisateur a demandé moins d'animations.
import { ref } from 'vue'

const photos = [
  { src: '/assets/galerie/chien-1.jpg', alt: 'Un chien au poil long dans un jardin' },
  { src: '/assets/galerie/chat-1.jpg', alt: 'Un chat tigré qui marche dans l\'herbe' },
  { src: '/assets/galerie/lapin-1.jpg', alt: 'Deux lapins dans une pelouse' },
  { src: '/assets/galerie/chien-2.jpg', alt: 'Un chien promené sur un chemin de campagne' },
  { src: '/assets/galerie/chat-2.jpg', alt: 'Un chat gris et blanc qui avance vers l\'objectif' },
  { src: '/assets/galerie/lapin-2.jpg', alt: 'Deux lièvres qui courent dans un champ' },
  { src: '/assets/galerie/chien-3.jpg', alt: 'Deux chiens sur un chemin en bois' },
]

const enPause = ref(false)
</script>

<template>
  <section class="bande-photos" aria-labelledby="titre-bande-photos">
    <div class="container bande-entete">
      <div>
        <span class="section-label">NOS COMPAGNONS</span>
        <h2 id="titre-bande-photos">Chiens, chats et lapins</h2>
      </div>
      <button
        type="button"
        class="btn btn-outline bande-bouton"
        :aria-pressed="enPause ? 'true' : 'false'"
        @click="enPause = !enPause"
      >
        <i :class="enPause ? 'fa-solid fa-play' : 'fa-solid fa-pause'" aria-hidden="true"></i>
        {{ enPause ? 'Relancer le défilement' : 'Mettre en pause' }}
      </button>
    </div>

    <div class="bande-fenetre">
      <ul :class="['bande-piste', { 'en-pause': enPause }]">
        <li v-for="photo in photos" :key="photo.src">
          <img :src="photo.src" :alt="photo.alt" loading="lazy" height="220" />
        </li>
        <!-- 2e copie pour un défilement sans coupure ; cachée aux lecteurs d'écran -->
        <li v-for="photo in photos" :key="'copie-' + photo.src" aria-hidden="true">
          <img :src="photo.src" alt="" loading="lazy" height="220" />
        </li>
      </ul>
    </div>
  </section>
</template>
