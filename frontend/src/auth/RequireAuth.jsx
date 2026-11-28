import { Navigate, Outlet, useLocation } from 'react-router'
import Loader from '../components/Loader'
import { useAuth } from './useAuth'

export default function RequireAuth() {
  const { user, ready } = useAuth()
  const location = useLocation()

  if (!ready) {
    return <Loader />
  }

  if (!user) {
    return <Navigate to="/login" replace state={{ from: location }} />
  }

  return <Outlet />
}
