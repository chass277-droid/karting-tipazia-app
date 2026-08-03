import { createContext, useContext, useState, useEffect } from 'react'
import api from '../services/api'
import Swal from 'sweetalert2'

const AuthContext = createContext(null)

export function AuthProvider({ children }) {
  const [user, setUser] = useState(() => {
    const stored = localStorage.getItem('user')
    return stored ? JSON.parse(stored) : null
  })
  const [chargement, setChargement] = useState(true)

  useEffect(() => {
    const token = localStorage.getItem('token')
    if (token && !user) {
      api.get('/me')
        .then((res) => {
          setUser(res.data)
          localStorage.setItem('user', JSON.stringify(res.data))
        })
        .catch(() => {})
        .finally(() => setChargement(false))
    } else {
      setChargement(false)
    }
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [])

  const login = async (email, password) => {
    const res = await api.post('/login', { email, password })
    localStorage.setItem('token', res.data.access_token)
    localStorage.setItem('user', JSON.stringify(res.data.user))
    setUser(res.data.user)
    Swal.fire({ icon: 'success', title: `Bienvenue, ${res.data.user.name} !`, timer: 1800, showConfirmButton: false })
  }

  const logout = async () => {
    try {
      await api.post('/logout')
    } catch (e) {
      // on déconnecte localement même si l'appel échoue
    }
    localStorage.removeItem('token')
    localStorage.removeItem('user')
    setUser(null)
  }

  return (
    <AuthContext.Provider value={{ user, login, logout, chargement }}>
      {children}
    </AuthContext.Provider>
  )
}

export function useAuth() {
  return useContext(AuthContext)
}
