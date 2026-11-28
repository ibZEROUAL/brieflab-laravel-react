import { http } from './client'

/** Liste paginée : { data, links, meta }. Filtres : page, perPage, type, q. */
export const listDocuments = (params = {}) => http.get('/documents', params)

export const getDocument = (id) => http.get(`/documents/${id}`).then((response) => response.data)

export const createDocument = (document) => http.post('/documents', document).then((response) => response.data)

export const updateDocument = (id, document) =>
  http.put(`/documents/${id}`, document).then((response) => response.data)

export const deleteDocument = (id) => http.delete(`/documents/${id}`)

export const indexDocument = (id) => http.post(`/documents/${id}/index`)
