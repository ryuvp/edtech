import { api } from './api'

export type User = {
  id: number
  name: string
  email: string
  role?: string
}

export type AuthResponse = {
  token: string
  token_type: 'Bearer'
  user: User
}

export type MeResponse = {
  user: User
}

export function register(payload: {
  name: string
  email: string
  password: string
  password_confirmation: string
}) {
  return api.post<AuthResponse>('/auth/register', payload)
}

export function login(payload: { email: string; password: string }) {
  return api.post<AuthResponse>('/auth/login', payload)
}

export function logout() {
  return api.post<{ ok: boolean }>('/auth/logout')
}

export function fetchMe() {
  return api.get<MeResponse>('/auth/me')
}
