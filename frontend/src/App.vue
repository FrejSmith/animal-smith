<script setup>
import BandePhotos from './components/BandePhotos.vue'
import { ref, watch } from 'vue'
import { RouterLink, RouterView, useRoute } from 'vue-router'

// Les liens du menu sont dans un tableau : on les affiche avec v-for
const liens = [
  { chemin: '/', texte: 'Accueil' },
  { chemin: '/services', texte: 'Nos services' },
  { chemin: '/tarifs', texte: 'Tarifs' },
  { chemin: '/gardiens', texte: 'Gardiens' },
  { chemin: '/faq', texte: 'FAQ' },
  { chemin: '/contact', texte: 'Contact' },
]

// Menu mobile : ouvert ou fermé
const menuOuvert = ref(false)

// On referme le menu quand on change de page
const route = useRoute()
watch(() => route.fullPath, () => {
  menuOuvert.value = false
})
</script>

<template>
  <a class="skip" href="#contenu">Aller au contenu</a>

  <header class="header">
    <div class="container nav-container">
      <RouterLink to="/" class="logo">
        <div class="logo-icon" aria-hidden="true"><i class="fa-solid fa-paw"></i></div>
        <div class="logo-text">
          <strong>ANIMAL <span>SMITH</span></strong>
          <small>Le bien-être de vos animaux, notre priorité</small>
        </div>
      </RouterLink>

      <!-- exact-active-class : la classe "active" de la maquette souligne la page courante -->
      <nav id="menu-principal" class="navigation" :class="{ open: menuOuvert }" aria-label="Navigation principale">
        <RouterLink
          v-for="lien in liens"
          :key="lien.chemin"
          :to="lien.chemin"
          class="nav-link"
          exact-active-class="active"
        >
          {{ lien.texte }}
        </RouterLink>
        <!-- Sur mobile, le bonhomme du header est masqué : le lien passe dans le menu -->
        <RouterLink to="/mon-espace" class="nav-link nav-compte" exact-active-class="active">Mon compte</RouterLink>
      </nav>

      <div class="header-actions">
        <!-- Bonhomme de la maquette : accès à la connexion et à l'inscription -->
        <RouterLink to="/mon-espace" class="account-button" aria-label="Mon compte : mon espace, connexion ou création de compte">
          <i class="fa-regular fa-user" aria-hidden="true"></i>
          <span>Mon compte</span>
        </RouterLink>
        <RouterLink to="/reservation" class="btn btn-primary header-booking">
          <i class="fa-regular fa-calendar" aria-hidden="true"></i>
          Réserver maintenant
        </RouterLink>
      </div>

      <!-- aria-expanded dit au lecteur d'écran si le menu est ouvert -->
      <button
        class="mobile-menu-button"
        type="button"
        aria-controls="menu-principal"
        :aria-expanded="menuOuvert ? 'true' : 'false'"
        :aria-label="menuOuvert ? 'Fermer le menu' : 'Ouvrir le menu'"
        @click="menuOuvert = !menuOuvert"
      >
        <i :class="menuOuvert ? 'fa-solid fa-xmark' : 'fa-solid fa-bars'" aria-hidden="true"></i>
      </button>
    </div>
  </header>

  <main id="contenu"><RouterView /></main>

  <!-- Bande de photos qui défile, juste avant le footer -->
  <BandePhotos />

  <footer class="footer">
    <div class="container footer-container">
      <div class="footer-brand">
        <RouterLink to="/" class="logo">
          <div class="logo-icon" aria-hidden="true"><i class="fa-solid fa-paw"></i></div>
          <div class="logo-text">
            <strong>ANIMAL <span>SMITH</span></strong>
            <small>Le bien-être de vos animaux</small>
          </div>
        </RouterLink>
      </div>
      <p>© 2026 Animal Smith. Tous droits réservés.</p>
    </div>
  </footer>
</template>
