import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'

export default defineConfig({
  plugins: [vue()],
  server: {
    // En développement, tout appel à /api est transmis au serveur PHP (Docker, port 8000).
    // Pour le navigateur, le front et l'API ont la même adresse : pas de problème de CORS.
    proxy: {
      '/api': 'http://localhost:8000',
      // Photos publiées par les gardiens (stockées par l'API dans uploads/)
      '/uploads': 'http://localhost:8000',
    },
  },
})
