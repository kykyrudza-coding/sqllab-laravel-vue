import { defineStore } from 'pinia'
import { ref } from 'vue'
import api, { unwrapApiData } from '../api'

export const useAuthStore = defineStore('auth', () => {
  const user  = ref(null)
  const token = ref(localStorage.getItem('token'))

  async function fetchMe() {
    const { data } = await api.get('/api/auth/me')
    user.value = unwrapApiData(data)
  }

  async function login(email, password) {
    const { data } = await api.post('/api/auth/login', { email, password })
    const payload = unwrapApiData(data)
    token.value = payload.token
    user.value  = payload.user
    localStorage.setItem('token', payload.token)
  }

  async function register(name, email, password, password_confirmation) {
    const { data } = await api.post('/api/auth/register', {
      name, email, password, password_confirmation,
    })
    const payload = unwrapApiData(data)
    token.value = payload.token
    user.value  = payload.user
    localStorage.setItem('token', payload.token)
  }

  async function logout() {
    await api.post('/api/auth/logout').catch(() => {})
    token.value = null
    user.value  = null
    localStorage.removeItem('token')
  }

  const isAuthenticated = () => !!token.value

  return { user, token, fetchMe, login, register, logout, isAuthenticated }
})
