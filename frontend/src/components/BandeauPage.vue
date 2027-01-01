<script setup>
// Bandeau en haut de chaque page interne : une photo, un voile vert, le titre de la page.
// Les props rendent le composant réutilisable : chaque page passe son texte et sa photo.
defineProps({
  label: { type: String, required: true },   // petit texte au-dessus du titre
  titre: { type: String, required: true },   // titre h1 de la page
  photo: { type: String, required: true },   // chemin de la photo, ex. /assets/photos/services.jpg
  texte: { type: String, default: '' },      // phrase d'introduction (facultative)
  cadrage: { type: String, default: 'center' }, // partie de la photo à garder visible, ex. 'center 30%'
})
</script>

<template>
  <!-- La photo est décorative : elle est en fond CSS, donc ignorée par les lecteurs d'écran -->
  <header class="bandeau-page" :style="{ '--photo': `url('${photo}')`, '--cadrage': cadrage }">
    <span class="section-label">{{ label }}</span>
    <h1>{{ titre }}</h1>
    <p v-if="texte" class="bandeau-texte">{{ texte }}</p>
  </header>
</template>
