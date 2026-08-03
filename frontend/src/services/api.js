import axios from 'axios'
import Swal from 'sweetalert2'

const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || 'http://localhost:8000/api',
  headers: { 'Content-Type': 'application/json' },
})

// Injecte automatiquement le token JWT sur chaque requête
api.interceptors.request.use((config) => {
  const token = localStorage.getItem('token')
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  return config
})

// Gestion centralisée des erreurs (401 => déconnexion, autres => toast)
api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      localStorage.removeItem('token')
      localStorage.removeItem('user')
      window.location.href = '/login'
    } else if (error.response?.status === 422) {
      const erreurs = error.response.data?.errors
      const premiereErreur = erreurs ? Object.values(erreurs)[0][0] : error.response.data?.message
      Swal.fire({ icon: 'warning', title: 'Vérifiez le formulaire', text: premiereErreur, timer: 3500 })
    } else {
      Swal.fire({
        icon: 'error',
        title: 'Erreur',
        text: error.response?.data?.message || 'Une erreur est survenue.',
        timer: 3500,
      })
    }
    return Promise.reject(error)
  }
)

export default api
