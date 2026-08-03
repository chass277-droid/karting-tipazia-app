import { useState } from 'react'
import { Outlet, NavLink } from 'react-router-dom'
import {
  LayoutDashboard, CalendarClock, Wrench, Users, Wallet,
  BarChart3, Package, Menu, X, LogOut,
} from 'lucide-react'
import { useAuth } from '../../context/AuthContext.jsx'

const LIENS = [
  { to: '/', label: 'Tableau de bord', icon: LayoutDashboard, roles: ['superviseur', 'accueil', 'pistard', 'mecanicien'] },
  { to: '/reservations', label: 'Réservations', icon: CalendarClock, roles: ['superviseur', 'accueil', 'pistard'] },
  { to: '/karts', label: 'Karts', icon: Wrench, roles: ['superviseur', 'accueil', 'pistard', 'mecanicien'] },
  { to: '/personnel', label: 'Personnel', icon: Users, roles: ['superviseur'] },
  { to: '/caisse', label: 'Caisse', icon: Wallet, roles: ['superviseur', 'accueil'] },
  { to: '/statistiques', label: 'Statistiques', icon: BarChart3, roles: ['superviseur', 'accueil'] },
  { to: '/stocks', label: 'Stocks', icon: Package, roles: ['superviseur', 'mecanicien'] },
]

export default function Layout() {
  const { user, logout } = useAuth()
  const [ouvert, setOuvert] = useState(false)

  const liensVisibles = LIENS.filter((lien) => lien.roles.includes(user?.role))

  return (
    <div className="flex h-screen overflow-hidden">
      {/* Sidebar */}
      <aside
        className={`fixed inset-y-0 left-0 z-30 w-64 transform bg-dark text-white transition-transform duration-200 md:static md:translate-x-0 ${
          ouvert ? 'translate-x-0' : '-translate-x-full'
        }`}
      >
        <div className="flex items-center justify-between px-5 py-5 border-b border-white/10">
          <div>
            <p className="text-lg font-bold text-primary-500">TIPAZIA PARC</p>
            <p className="text-xs text-white/60">Gestion Karting</p>
          </div>
          <button className="md:hidden" onClick={() => setOuvert(false)}>
            <X size={22} />
          </button>
        </div>

        <nav className="mt-4 flex flex-col gap-1 px-3">
          {liensVisibles.map(({ to, label, icon: Icon }) => (
            <NavLink
              key={to}
              to={to}
              end={to === '/'}
              onClick={() => setOuvert(false)}
              className={({ isActive }) =>
                `flex items-center gap-3 rounded-lg px-3 py-3 text-sm transition ${
                  isActive ? 'bg-primary-600 text-white' : 'text-white/80 hover:bg-white/10'
                }`
              }
            >
              <Icon size={18} />
              {label}
            </NavLink>
          ))}
        </nav>

        <div className="absolute bottom-0 w-full border-t border-white/10 p-4">
          <p className="text-sm font-medium">{user?.name}</p>
          <p className="text-xs text-white/50 capitalize mb-3">{user?.role}</p>
          <button
            onClick={logout}
            className="flex items-center gap-2 text-sm text-white/70 hover:text-white"
          >
            <LogOut size={16} /> Déconnexion
          </button>
        </div>
      </aside>

      {ouvert && (
        <div
          className="fixed inset-0 z-20 bg-black/40 md:hidden"
          onClick={() => setOuvert(false)}
        />
      )}

      {/* Contenu principal */}
      <div className="flex-1 flex flex-col overflow-hidden">
        <header className="flex items-center justify-between bg-white px-4 py-3 shadow-sm md:hidden">
          <button onClick={() => setOuvert(true)}>
            <Menu size={24} />
          </button>
          <span className="font-bold text-primary-600">TIPAZIA PARC</span>
          <span className="w-6" />
        </header>

        <main className="flex-1 overflow-y-auto p-4 md:p-6">
          <Outlet />
        </main>
      </div>
    </div>
  )
}
