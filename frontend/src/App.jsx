import { Routes, Route, Navigate } from 'react-router-dom'
import { useAuth } from './context/AuthContext.jsx'
import Layout from './components/layout/Layout.jsx'
import Login from './pages/Login.jsx'
import Dashboard from './pages/Dashboard.jsx'
import Reservations from './pages/Reservations.jsx'
import Karts from './pages/Karts.jsx'
import Personnel from './pages/Personnel.jsx'
import Caisse from './pages/Caisse.jsx'
import Statistiques from './pages/Statistiques.jsx'
import Stocks from './pages/Stocks.jsx'

function RouteProtegee({ children }) {
  const { user, chargement } = useAuth()

  if (chargement) {
    return <div className="flex h-screen items-center justify-center">Chargement...</div>
  }

  return user ? children : <Navigate to="/login" replace />
}

export default function App() {
  return (
    <Routes>
      <Route path="/login" element={<Login />} />
      <Route
        path="/"
        element={
          <RouteProtegee>
            <Layout />
          </RouteProtegee>
        }
      >
        <Route index element={<Dashboard />} />
        <Route path="reservations" element={<Reservations />} />
        <Route path="karts" element={<Karts />} />
        <Route path="personnel" element={<Personnel />} />
        <Route path="caisse" element={<Caisse />} />
        <Route path="statistiques" element={<Statistiques />} />
        <Route path="stocks" element={<Stocks />} />
      </Route>
      <Route path="*" element={<Navigate to="/" replace />} />
    </Routes>
  )
}
