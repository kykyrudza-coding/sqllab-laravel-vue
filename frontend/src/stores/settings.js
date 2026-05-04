import { computed, ref, watch } from 'vue'
import { defineStore } from 'pinia'

const readBool = (key, fallback) => {
  const value = localStorage.getItem(key)
  if (value === null) return fallback
  return value === 'true'
}

export const useSettingsStore = defineStore('settings', () => {
  const theme = ref(localStorage.getItem('theme') || 'light')
  const compactList = ref(readBool('compactList', false))
  const showDescriptions = ref(readBool('showDescriptions', true))
  const defaultLevel = ref(localStorage.getItem('defaultLevel') || 'all')

  const isDark = computed(() => theme.value === 'dark')

  function setTheme(value) {
    theme.value = value === 'dark' ? 'dark' : 'light'
  }

  function toggleTheme() {
    setTheme(isDark.value ? 'light' : 'dark')
  }

  watch(theme, (value) => localStorage.setItem('theme', value), { immediate: true })
  watch(compactList, (value) => localStorage.setItem('compactList', String(value)), { immediate: true })
  watch(showDescriptions, (value) => localStorage.setItem('showDescriptions', String(value)), { immediate: true })
  watch(defaultLevel, (value) => localStorage.setItem('defaultLevel', value), { immediate: true })

  return {
    theme,
    compactList,
    showDescriptions,
    defaultLevel,
    isDark,
    setTheme,
    toggleTheme,
  }
})
