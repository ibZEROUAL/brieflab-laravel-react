import { useState } from 'react'

/**
 * Enveloppe une action (POST, PATCH, DELETE…) : expose `pending` et `error`.
 * `run` renvoie le résultat de l'action, ou `undefined` si elle a échoué.
 */
export function useAsyncAction(action) {
  const [pending, setPending] = useState(false)
  const [error, setError] = useState(null)

  async function run(...args) {
    setPending(true)
    setError(null)
    try {
      return await action(...args)
    } catch (caught) {
      setError(caught)
      return undefined
    } finally {
      setPending(false)
    }
  }

  return { run, pending, error, clearError: () => setError(null) }
}
