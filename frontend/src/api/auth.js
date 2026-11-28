import { http } from './client'

/** @returns {Promise<{ token: string, user: object }>} */
export const login = (email, password) => http.post('/auth/login', { email, password })

export const fetchCurrentUser = () => http.get('/auth/me').then((response) => response.data)

export const logout = () => http.post('/auth/logout')
