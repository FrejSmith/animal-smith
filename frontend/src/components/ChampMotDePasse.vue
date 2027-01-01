<script setup>
// Champ mot de passe avec un bouton « œil » pour afficher ou masquer la saisie.
// Réutilisé par les pages Connexion, Inscription et Réinitialisation.
import { ref } from 'vue'

defineProps({
  id: { type: String, required: true },
  label: { type: String, required: true },
  autocomplete: { type: String, default: 'current-password' },
  minlength: { type: Number, default: null },
  aide: { type: String, default: '' },     // id d'un texte d'aide lié au champ
})
const modele = defineModel({ type: String, default: '' }) // v-model du parent
const visible = ref(false)
</script>

<template>
  <div class="form-group full-width">
    <label :for="id">{{ label }}</label>
    <div class="champ-mdp">
      <input
        :id="id"
        v-model="modele"
        :type="visible ? 'text' : 'password'"
        :autocomplete="autocomplete"
        :minlength="minlength"
        :aria-describedby="aide || null"
        required
      />
      <button
        type="button"
        class="bouton-oeil"
        :aria-label="visible ? 'Masquer le mot de passe' : 'Afficher le mot de passe'"
        :aria-pressed="visible ? 'true' : 'false'"
        :aria-controls="id"
        @click="visible = !visible"
      >
        <i :class="visible ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye'" aria-hidden="true"></i>
      </button>
    </div>
    <slot />
  </div>
</template>

<style scoped>
.champ-mdp { position: relative; }
.champ-mdp input { width: 100%; padding-right: 52px; }
.bouton-oeil {
  position: absolute; top: 50%; right: 4px; transform: translateY(-50%);
  width: 44px; height: 44px; border: 0; border-radius: 10px;
  background: transparent; color: var(--ink-700); font-size: 18px; cursor: pointer;
}
.bouton-oeil:hover { color: var(--green); background: var(--surface-2); }
</style>
