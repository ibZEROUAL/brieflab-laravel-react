import { NavLink, Outlet, useNavigate } from 'react-router'
import { useAuth } from '../auth/useAuth'

const NAV_ITEMS = [
  { to: '/documents', label: 'Documents' },
  { to: '/competences', label: 'Référentiel' },
  { to: '/briefs', label: 'Briefs', end: true },
  { to: '/briefs/generate', label: 'Générer un brief' },
  { to: '/assistant', label: 'Assistant référentiel' },
]

export default function Layout() {
  const { user, logout } = useAuth()
  const navigate = useNavigate()

  async function handleLogout() {
    await logout()
    navigate('/login', { replace: true })
  }

  return (
    <div className="app">
      <header className="app-header">
        <NavLink to="/" className="brand">
          BriefLab
        </NavLink>
        <nav className="main-nav">
          {NAV_ITEMS.map((item) => (
            <NavLink key={item.to} to={item.to} end={item.end}>
              {item.label}
            </NavLink>
          ))}
        </nav>
        <div className="user-menu">
          <span>{user.name}</span>
          <button type="button" className="button button--ghost" onClick={handleLogout}>
            Déconnexion
          </button>
        </div>
      </header>
      <main className="app-main">
        <Outlet />
      </main>
    </div>
  )
}
