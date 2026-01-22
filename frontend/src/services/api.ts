const API_BASE_URL = import.meta.env.VITE_API_BASE_URL ?? '/api'

export type ApiError = {
  status: number
  message: string
  errors?: Record<string, string[]>
}

function getAuthToken() {
  return localStorage.getItem('auth_token')
}

function clearAuthToken() {
  localStorage.removeItem('auth_token')
}

async function request<T>(path: string, options: RequestInit = {}): Promise<T> {
  const headers = new Headers(options.headers)
  headers.set('Accept', 'application/json')

  if (!(options.body instanceof FormData)) {
    headers.set('Content-Type', 'application/json')
  }

  const token = getAuthToken()
  if (token) {
    headers.set('Authorization', `Bearer ${token}`)
  }

  const response = await fetch(`${API_BASE_URL}${path}`, {
    ...options,
    headers,
  })

  if (!response.ok) {
    const payload = await response.json().catch(() => ({}))
    if (response.status === 401) {
      clearAuthToken()
      window.location.href = '/login'
    }
    throw {
      status: response.status,
      message: payload.message ?? 'Request failed',
      errors: payload.errors ?? undefined,
    } satisfies ApiError
  }

  return response.json() as Promise<T>
}

export const api = {
  get: <T>(path: string) => request<T>(path),
  post: <T>(path: string, body?: unknown) =>
    request<T>(path, {
      method: 'POST',
      body: body ? JSON.stringify(body) : undefined,
    }),
  patch: <T>(path: string, body?: unknown) =>
    request<T>(path, {
      method: 'PATCH',
      body: body ? JSON.stringify(body) : undefined,
    }),
}
