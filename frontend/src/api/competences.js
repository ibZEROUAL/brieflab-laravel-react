import { http } from './client'

export const listCompetences = (type) => http.get('/competences', { type }).then((response) => response.data)
