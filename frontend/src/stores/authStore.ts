import { defineStore } from 'pinia'
import { fetchMe, login, logout, register, type User } from '@/services/auth'

const TOKEN_KEY = 'auth_token'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    token: localStorage.getItem(TOKEN_KEY) as string | null,
    user: null as User | null,
    loading: false,
  }),
  getters: {
    isAuthenticated: (state) => Boolean(state.token),
  },
  actions: {
    async login(credentials: { email: string; password: string }) {
      this.loading = true
      try {
        const response = await login(credentials)
        this.token = response.token
        this.user = response.user
        localStorage.setItem(TOKEN_KEY, response.token)
        return response
      } finally {
        this.loading = false
      }
    },
    async register(payload: {
      name: string
      email: string
      password: string
      password_confirmation: string
    }) {
      this.loading = true
      try {
        const response = await register(payload)
        this.token = response.token
        this.user = response.user
        localStorage.setItem(TOKEN_KEY, response.token)
        return response
      } finally {
        this.loading = false
      }
    },
    async logout() {
      this.loading = true
      try {
        await logout()
      } finally {
        this.token = null
        this.user = null
        localStorage.removeItem(TOKEN_KEY)
        this.loading = false
      }
    },
    async fetchMe() {
      if (!this.token) return null
      this.loading = true
      try {
        const response = await fetchMe()
        this.user = response.user
        return response
      } catch {
        this.token = null
        this.user = null
        localStorage.removeItem(TOKEN_KEY)
        return null
      } finally {
        this.loading = false
      }
    },
  },
})
