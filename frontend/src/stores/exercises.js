import { defineStore } from 'pinia'
import { ref } from 'vue'
import api, { unwrapApiData } from '../api'

export const useExercisesStore = defineStore('exercises', () => {
  const list    = ref([])
  const current = ref(null)
  const loading = ref(false)

  async function fetchAll(level = null) {
    loading.value = true
    try {
      const params = level ? { level } : {}
      const { data } = await api.get('/api/exercises', { params })
      list.value = unwrapApiData(data)
    } finally {
      loading.value = false
    }
  }

  async function fetchOne(id) {
    loading.value = true
    try {
      const { data } = await api.get(`/api/exercises/${id}`)
      current.value = unwrapApiData(data)
    } finally {
      loading.value = false
    }
  }

  async function runQuery(exerciseId, query) {
    const { data } = await api.post(`/api/exercises/${exerciseId}/run`, { query })
    return unwrapApiData(data)
  }

  async function analyzeQuery(exerciseId, query) {
    const { data } = await api.post(`/api/exercises/${exerciseId}/analyze`, { query })
    return unwrapApiData(data)
  }

  async function create(payload) {
    const { data } = await api.post('/api/exercises', payload)
    const exercise = unwrapApiData(data)
    list.value = [exercise, ...list.value]
    return exercise
  }

  return { list, current, loading, fetchAll, fetchOne, runQuery, analyzeQuery, create }
})
