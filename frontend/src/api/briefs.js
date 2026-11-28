import { http } from './client'

/** Liste paginée : { data, links, meta }. Filtres : page, perPage, status, origin. */
export const listBriefs = (params = {}) => http.get('/briefs', params)

export const getBrief = (id) => http.get(`/briefs/${id}`).then((response) => response.data)

export const createBrief = (brief) => http.post('/briefs', brief).then((response) => response.data)

export const updateBrief = (id, brief) => http.put(`/briefs/${id}`, brief).then((response) => response.data)

export const validateBrief = (id) => http.patch(`/briefs/${id}/validate`).then((response) => response.data)

export const deleteBrief = (id) => http.delete(`/briefs/${id}`)
