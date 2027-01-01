import { createRouter, createWebHistory } from 'vue-router'
import { nextTick } from 'vue'
import HomeView from '../views/HomeView.vue'
import ServicesView from '../views/ServicesView.vue'
import TarifsView from '../views/TarifsView.vue'
import GardiensView from '../views/GardiensView.vue'
import FaqView from '../views/FaqView.vue'
import ContactView from '../views/ContactView.vue'
import ReservationView from '../views/ReservationView.vue'
import ConnexionView from '../views/ConnexionView.vue'
import InscriptionView from '../views/InscriptionView.vue'
import MotDePasseOublieView from '../views/MotDePasseOublieView.vue'
import ReinitialiserView from '../views/ReinitialiserView.vue'
import MonEspaceView from '../views/MonEspaceView.vue'
import EspaceGardienView from '../views/EspaceGardienView.vue'

// meta.titre : le titre de l'onglet de chaque page (accessibilité, RGAA 8.6)
const routes = [
  { path: '/', component: HomeView, meta: { titre: 'Accueil' } },
  { path: '/services', component: ServicesView, meta: { titre: 'Nos services' } },
  { path: '/tarifs', component: TarifsView, meta: { titre: 'Tarifs' } },
  { path: '/gardiens', component: GardiensView, meta: { titre: 'Nos gardiens' } },
  { path: '/faq', component: FaqView, meta: { titre: 'Questions fréquentes' } },
  { path: '/contact', component: ContactView, meta: { titre: 'Contact' } },
  { path: '/reservation', component: ReservationView, meta: { titre: 'Réserver une garde' } },
  { path: '/connexion', component: ConnexionView, meta: { titre: 'Se connecter' } },
  { path: '/inscription', component: InscriptionView, meta: { titre: 'Créer un compte' } },
  { path: '/mot-de-passe-oublie', component: MotDePasseOublieView, meta: { titre: 'Mot de passe oublié' } },
  { path: '/reinitialiser', component: ReinitialiserView, meta: { titre: 'Nouveau mot de passe' } },
  { path: '/mon-espace', component: MonEspaceView, meta: { titre: 'Mon espace' } },
  { path: '/espace-gardien', component: EspaceGardienView, meta: { titre: 'Espace gardien' } },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior: () => ({ top: 0 }),
})

let premierChargement = true

// Après chaque changement de page
router.afterEach(async (to) => {
  // 1. Un titre d'onglet différent pour chaque page
  document.title = `${to.meta.titre} - Animal Smith`

  // 2. Au premier affichage, on laisse le focus où il est
  if (premierChargement) {
    premierChargement = false
    return
  }

  // 3. Sinon, on place le focus sur le titre h1 de la nouvelle page :
  //    un lecteur d'écran annonce ainsi la nouvelle page
  await nextTick()
  const titre = document.querySelector('main h1')
  if (titre) {
    titre.setAttribute('tabindex', '-1') // un h1 n'est pas focusable par défaut
    titre.focus()
  }
})

export default router
