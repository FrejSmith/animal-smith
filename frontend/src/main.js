import { createApp } from 'vue'
import App from './App.vue'
import router from './router'
import './site.css' // charte graphique de la maquette (header, hero, cartes, boutons)
import './style.css' // ajouts propres au front Vue (accessibilité, messages, formulaires)

createApp(App).use(router).mount('#app')
