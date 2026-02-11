import api from './api'

export const getNotifikasi = () => api.get('/notifikasi')
export const readNotifikasi = (id) =>
  api.put(`/notifikasi/${id}/read`)
