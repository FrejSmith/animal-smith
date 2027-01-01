<script setup>
import { RouterLink } from 'vue-router'
import DiaporamaPhotos from '../components/DiaporamaPhotos.vue'

// Photos du diaporama : texte alternatif et partie de la photo à garder visible
const photos = [
  { src: '/assets/photos/accueil.jpg', alt: 'Un grand chien se penche vers un chaton gris', cadrage: '55% 60%' },
  { src: '/assets/photos/services.jpg', alt: 'Un chien roux et un chat tigré assis dans l\'herbe', cadrage: 'center 40%' },
  { src: '/assets/photos/contact.jpg', alt: 'Un petit chien blond et un chaton dans les fleurs', cadrage: 'center' },
  { src: '/assets/photos/gardiens.jpg', alt: 'Un chien blanc tape dans la main de son gardien', cadrage: 'center 40%' },
  { src: '/assets/photos/tarifs.jpg', alt: 'Une personne caresse un chien et un chat sur le canapé', cadrage: '60% center' },
  { src: '/assets/photos/faq.jpg', alt: 'Un lapin debout dans l\'herbe', cadrage: 'center 30%' },
]

// Les cartes de services sont dans un tableau : affichées avec v-for
const services = [
  { titre: 'Garde à domicile', texte: 'Votre animal reste dans un environnement chaleureux et sécurisé.', icone: 'fa-solid fa-house-chimney', couleur: 'service-green' },
  { titre: 'Promenade', texte: "Des promenades quotidiennes adaptées à l'énergie de votre chien.", icone: 'fa-solid fa-person-walking', couleur: 'service-yellow' },
  { titre: 'Visite à domicile', texte: 'Visites et soins personnalisés pour vos chats et vos lapins.', icone: 'fa-solid fa-cat', couleur: 'service-purple' },
  { titre: 'Garde longue durée', texte: 'Pour vos absences prolongées, une garde en toute sérénité.', icone: 'fa-regular fa-calendar-days', couleur: 'service-orange' },
  { titre: 'Garde week-end', texte: "Besoin d'une solution pour le week-end ? On s'occupe de tout.", icone: 'fa-solid fa-dog', couleur: 'service-blue' },
]
</script>

<template>
  <section class="hero">
    <div class="container hero-container">
      <div class="hero-content">
        <div class="hero-decoration"></div>
        <h1>Le meilleur endroit<br />pour faire garder<br /><span>vos animaux</span></h1>
        <p class="hero-description">
          ANIMAL SMITH prend soin de vos compagnons comme s'ils étaient les nôtres.
          Des services de garde fiables, sécurisés et adaptés à chaque animal.
        </p>
        <div class="hero-buttons">
          <RouterLink to="/reservation" class="btn btn-primary btn-large">
            <i class="fa-regular fa-calendar" aria-hidden="true"></i>
            Réserver maintenant
          </RouterLink>
          <RouterLink to="/services" class="btn btn-outline btn-large">Découvrir nos services</RouterLink>
        </div>
      </div>

      <div class="hero-image-wrapper">
        <!-- Les photos défilent en boucle (composant DiaporamaPhotos) -->
        <DiaporamaPhotos :photos="photos" />
        <div class="hero-image-overlay"></div>
        <div class="floating-card card-security">
          <div class="floating-icon green-icon" aria-hidden="true"><i class="fa-solid fa-shield-halved"></i></div>
          <div>
            <h2 class="floating-titre">Sécurité garantie</h2>
            <p>Vos animaux sont entre<br />de bonnes mains</p>
          </div>
        </div>
        <div class="floating-card card-love">
          <div class="floating-icon yellow-icon" aria-hidden="true"><i class="fa-solid fa-heart"></i></div>
          <div>
            <h2 class="floating-titre">Amour et attention</h2>
            <p>Des gardiens passionnés<br />et bienveillants</p>
          </div>
        </div>
        <div class="floating-card card-photo">
          <div class="floating-icon purple-icon" aria-hidden="true"><i class="fa-solid fa-camera"></i></div>
          <div>
            <h2 class="floating-titre">Suivi personnalisé</h2>
            <p>Des nouvelles et photos<br />pendant la garde</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="services-section section">
    <div class="container">
      <div class="section-heading">
        <span class="section-label">NOS SERVICES</span>
        <h2>Des services adaptés à chaque besoin</h2>
        <p>Nous proposons une gamme complète de services pour assurer le bien-être de votre animal.</p>
      </div>

      <div class="services-grid">
        <article v-for="service in services" :key="service.titre" class="service-card">
          <div class="service-icon" :class="service.couleur" aria-hidden="true"><i :class="service.icone"></i></div>
          <div class="service-content">
            <h3>{{ service.titre }}</h3>
            <p>{{ service.texte }}</p>
            <RouterLink to="/services">En savoir plus <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></RouterLink>
          </div>
        </article>
      </div>

      <div class="statistics-box">
        <div class="stat-item">
          <div class="stat-icon stat-green" aria-hidden="true"><i class="fa-solid fa-paw"></i></div>
          <div><strong>3</strong><span>Espèces accueillies</span></div>
        </div>
        <div class="stat-item">
          <div class="stat-icon stat-yellow" aria-hidden="true"><i class="fa-solid fa-house-chimney"></i></div>
          <div><strong>4</strong><span>Services de garde</span></div>
        </div>
        <div class="stat-item">
          <div class="stat-icon stat-purple" aria-hidden="true"><i class="fa-solid fa-euro-sign"></i></div>
          <div><strong>25 €</strong><span>La visite</span></div>
        </div>
        <div class="stat-item">
          <div class="stat-icon stat-orange" aria-hidden="true"><i class="fa-solid fa-camera"></i></div>
          <div><strong>Photos</strong><span>Pendant chaque garde</span></div>
        </div>
        <div class="stat-cta">
          <h3>Prêt à réserver ?</h3>
          <p>Offrez à votre animal le meilleur</p>
          <RouterLink to="/reservation" class="btn btn-white">
            <i class="fa-regular fa-calendar" aria-hidden="true"></i> Réserver maintenant
          </RouterLink>
        </div>
      </div>
    </div>
  </section>
</template>

<style scoped>
/* h2 (et non h3) pour respecter l ordre des titres ; même taille que la maquette */
.floating-titre { font-size: 12px; margin: 3px 0 5px; }
</style>
