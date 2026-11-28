const API_URL = (import.meta.env.VITE_API_URL ?? 'http://localhost:8000/api').replace(/\/$/, '')

const TOKEN_KEY = 'brieflab_token'

export const tokenStorage = {
  get: () => localStorage.getItem(TOKEN_KEY),
  set: (token) => localStorage.setItem(TOKEN_KEY, token),
  clear: () => localStorage.removeItem(TOKEN_KEY),
}

/**
 * Erreur renvoyée par l'API : status HTTP, message et éventuelles erreurs
 * de validation au format Laravel ({ champ: [messages] }).
 */
export class ApiError extends Error {
  constructor(status, message, errors = {}) {
    super(message)
    this.name = 'ApiError'
    this.status = status
    this.errors = errors
  }
}

let unauthorizedHandler = () => {}

/** Enregistre la fonction appelée quand l'API répond 401 (token expiré ou révoqué). */
export function onUnauthorized(handler) {
  unauthorizedHandler = handler
}

function buildUrl(path, query = {}) {
  const url = new URL(`${API_URL}${path}`)

  Object.entries(query).forEach(([key, value]) => {
    if (value !== undefined && value !== null && value !== '') {
      url.searchParams.set(key, value)
    }
  })

  return url
}

export async function apiRequest(path, { method = 'GET', body, query } = {}) {
  const token = tokenStorage.get()
  const headers = { Accept: 'application/json' }

  if (token) {
    headers.Authorization = `Bearer ${token}`
  }
  if (body !== undefined) {
    headers['Content-Type'] = 'application/json'
  }

  let response
  try {
    response = await fetch(buildUrl(path, query), {
      method,
      headers,
      body: body !== undefined ? JSON.stringify(body) : undefined,
    })
  } catch {
    throw new ApiError(0, "Impossible de joindre l'API. Vérifiez que le serveur backend est démarré.")
  }

  if (response.status === 204) {
    return null
  }

  const data = await response.json().catch(() => null)

  if (!response.ok) {
    if (response.status === 401 && token) {
      tokenStorage.clear()
      unauthorizedHandler()
    }

    throw new ApiError(response.status, data?.message ?? `Erreur HTTP ${response.status}`, data?.errors ?? {})
  }

  return data
}

export const http = {
  get: (path, query) => apiRequest(path, { query }),
  post: (path, body) => apiRequest(path, { method: 'POST', body }),
  put: (path, body) => apiRequest(path, { method: 'PUT', body }),
  patch: (path, body) => apiRequest(path, { method: 'PATCH', body }),
  delete: (path) => apiRequest(path, { method: 'DELETE' }),
}
