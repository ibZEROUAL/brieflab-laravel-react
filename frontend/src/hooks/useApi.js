import { useCallback, useEffect, useState } from 'react'

/**
 * Exécute une requête au montage et à chaque changement de `fetcher`.
 * `fetcher` doit être mémorisé avec useCallback par le composant appelant.
 *
 * @returns {{ data: any, error: Error|null, loading: boolean, reload: () => void }}
 */
export function useApi(fetcher) {
  const [reloadKey, setReloadKey] = useState(0)
  const [result, setResult] = useState({ fetcher: null, reloadKey: null, data: null, error: null })

  useEffect(() => {
    let cancelled = false

    fetcher()
      .then((data) => {
        if (!cancelled) setResult({ fetcher, reloadKey, data, error: null })
      })
      .catch((error) => {
        if (!cancelled) setResult({ fetcher, reloadKey, data: null, error })
      })

    return () => {
      cancelled = true
    }
  }, [fetcher, reloadKey])

  const reload = useCallback(() => setReloadKey((key) => key + 1), [])

  // Chargement en cours tant que le dernier résultat ne correspond pas à la requête courante.
  const loading = result.fetcher !== fetcher || result.reloadKey !== reloadKey

  return { data: result.data, error: result.error, loading, reload }
}
