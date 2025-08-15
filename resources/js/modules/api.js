import axios from 'axios'

export const api = axios.create({
  baseURL: 'http://127.0.0.1:8000/api',
  headers: { Accept: 'application/json' }
})

export function setToken (token) {
  if (token) {
    const authHeader = `Bearer ${token}`
    api.defaults.headers.common.Authorization = authHeader       // instance api
    axios.defaults.headers.common.Authorization = authHeader     // axios global
    localStorage.setItem('auth_token', token)
  } else {
    delete api.defaults.headers.common.Authorization
    delete axios.defaults.headers.common.Authorization
    localStorage.removeItem('auth_token')
  }
}