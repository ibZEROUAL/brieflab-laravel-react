import { useEffect, useMemo, useState } from 'react'
import * as authApi from '../api/auth'
import { onUnauthorized, tokenStorage } from '../api/client'
import { AuthContext } from './AuthContext'

export function AuthProvider({ children }) {
  const [user, setUser] = useState(null)
  const [ready, setReady] = useState(() => !tokenStorage.get())

  useEffect(() => {
    onUnauthorized(() => setUser(null))
  }, [])

  // Au chargement, restaure la session si un token est présent.
  useEffect(() => {
    if (!tokenStorage.get()) return

    authApi
      .fetchCurrentUser()
      .then(setUser)
      .catch(() => tokenStorage.clear())
      .finally(() => setReady(true))
  }, [])

  const value = useMemo(
    () => ({
      user,
      ready,
      async login(email, password) {
        const { token, user: loggedUser } = await authApi.login(email, password)
        tokenStorage.set(token)
        setUser(loggedUser)
      },
      async logout() {
        try {
          await authApi.logout()
        } finally {
          tokenStorage.clear()
          setUser(null)
        }
      },
    }),
    [user, ready],
  )

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>
}
