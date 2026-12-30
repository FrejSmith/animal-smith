<script setup>
// Le composant reçoit un gardien du parent grâce aux props
defineProps({ gardien: { type: Object, required: true } })
</script>

<template>
  <article class="info-card">
    <i class="fa-solid fa-user-shield" aria-hidden="true"></i>
    <h2>{{ gardien.nom }}</h2>
    <p>{{ gardien.presentation }}</p>
    <p class="petit">Animaux acceptés : {{ gardien.animaux.join(', ') }}</p>
  </article>
</template>
