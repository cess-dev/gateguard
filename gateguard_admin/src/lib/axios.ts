import axios from 'axios'

const api = axios.create({
  baseURL: 'http://192.168.1.5:8000/api',
  headers: { Accept: 'application/json' },
})

// Attach token automatically
api.interceptors.request.use((config) => {
  const token = localStorage.getItem('token')
  if (token) config.headers.Authorization = `Bearer ${token}`
  return config
})

export default api