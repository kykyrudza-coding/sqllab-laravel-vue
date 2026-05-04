import axios from 'axios'

const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL ?? 'http://localhost:8000',
  headers: { Accept: 'application/json' },
})

api.interceptors.request.use((config) => {
  const token = localStorage.getItem('token')
  if (token) config.headers.Authorization = `Bearer ${token}`
  return config
})

api.interceptors.response.use(
  (r) => r,
  (error) => {
    if (error.response?.status === 401) {
      localStorage.removeItem('token')
      window.location.href = '/login'
    }
    return Promise.reject(error)
  },
)

export function unwrapApiData(payload) {
  const data = payload && Object.prototype.hasOwnProperty.call(payload, 'data')
    ? payload.data
    : payload

  return unwrapJsonApi(data)
}

export function unwrapJsonApi(value) {
  if (Array.isArray(value)) {
    return value.map((item) => unwrapJsonApi(item))
  }

  if (!value || typeof value !== 'object') {
    return value
  }

  if (Object.prototype.hasOwnProperty.call(value, 'type') && Object.prototype.hasOwnProperty.call(value, 'attributes')) {
    const attributes = unwrapJsonApi(value.attributes ?? {})
    const relationships = unwrapJsonApi(value.relationships ?? {})
    const hasRelationships = relationships && Object.keys(relationships).length > 0

    return {
      id: normalizeJsonApiId(value.id),
      ...attributes,
      ...(hasRelationships ? { relationships } : {}),
    }
  }

  return Object.fromEntries(
    Object.entries(value).map(([key, item]) => [key, unwrapJsonApi(item)]),
  )
}

function normalizeJsonApiId(id) {
  if (id === null || id === undefined) return id

  const numeric = Number(id)
  return Number.isInteger(numeric) && String(numeric) === String(id) ? numeric : id
}

export default api
