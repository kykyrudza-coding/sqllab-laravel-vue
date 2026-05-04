<script setup>
import { computed, onMounted, ref, watch } from 'vue'
import api, { unwrapApiData } from '../api'
import ExerciseCard from '../components/ExerciseCard.vue'
import { useExercisesStore } from '../stores/exercises'
import { useSettingsStore } from '../stores/settings'

const store = useExercisesStore()
const settings = useSettingsStore()

const search = ref('')
const selectedLevel = ref(settings.defaultLevel)
const progressRows = ref([])

const levels = [
  { key: 'all', label: 'Усі' },
  { key: 'basic', label: 'Базові' },
  { key: 'intermediate', label: 'Середні' },
  { key: 'advanced', label: 'Просунуті' },
]

const levelNames = {
  basic: 'Базові',
  intermediate: 'Середні',
  advanced: 'Просунуті',
}

const progressByExercise = computed(() => {
  const map = new Map()
  for (const row of progressRows.value) map.set(row.exercise_id, row)
  return map
})

const filtered = computed(() => {
  const term = search.value.trim().toLowerCase()
  return store.list.filter((exercise) => {
    const matchesLevel = selectedLevel.value === 'all' || exercise.level === selectedLevel.value
    const plainDescription = exercise.description?.replace(/\*\*(.+?)\*\*/g, '$1').replace(/`(.+?)`/g, '$1') ?? ''
    const matchesSearch = !term || `${exercise.title} ${plainDescription}`.toLowerCase().includes(term)
    return matchesLevel && matchesSearch
  })
})

const stats = computed(() => {
  const completed = progressRows.value.filter((row) => row.status === 'completed').length
  const attempted = progressRows.value.length
  const own = store.list.filter((exercise) => exercise.is_owner).length

  return [
    { label: 'Завдань', value: store.list.length },
    { label: 'Виконано', value: completed },
    { label: 'У роботі', value: attempted - completed },
    { label: 'Мої', value: own },
  ]
})

watch(() => settings.defaultLevel, (value) => {
  selectedLevel.value = value
})

async function fetchProgress() {
  const { data } = await api.get('/api/progress')
  progressRows.value = unwrapApiData(data)
}

onMounted(async () => {
  await Promise.all([
    store.fetchAll(),
    fetchProgress().catch(() => {
      progressRows.value = []
    }),
  ])
})
</script>

<template>
  <div class="h-full overflow-y-auto p-[34px] max-[760px]:p-[22px_16px]">
    <section class="mb-6 flex min-h-[126px] items-end justify-between gap-6 max-[760px]:flex-col max-[760px]:items-stretch">
      <div class="relative z-10">
        <div class="absolute -inset-1 rounded-lg bg-[var(--accent)]/10 blur-xl opacity-0 transition duration-500 group-hover:opacity-100"></div>
        <p class="mb-2 text-xs font-extrabold uppercase tracking-[0.1em] text-[var(--accent)] drop-shadow-sm">Практика</p>
        <h1 class="mb-3 text-[clamp(32px,5vw,56px)] font-black leading-tight tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-[var(--text)] to-[var(--muted)]">Завдання SQL</h1>
        <p class="m-0 max-w-[720px] text-lg leading-relaxed text-[var(--muted)]">
          Обирай вправу, запускай запити в браузері, відстежуй прогрес і додавай власні завдання для практики.
        </p>
      </div>

      <router-link
        to="/exercises/new"
        class="group relative inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl border border-[var(--accent)] bg-[var(--accent)] px-5 text-sm font-bold text-white shadow-lg shadow-[var(--accent)]/20 transition-all hover:-translate-y-0.5 hover:shadow-xl hover:shadow-[var(--accent)]/30 hover:border-[var(--accent-strong)] hover:bg-[var(--accent-strong)]"
      >
        <svg class="size-4 transition-transform group-hover:scale-110" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
        Створити завдання
      </router-link>
    </section>

    <section class="mb-8 grid grid-cols-4 gap-4 max-[760px]:grid-cols-2">
      <div v-for="item in stats" :key="item.label" class="group flex min-h-[100px] flex-col justify-between rounded-xl border border-[var(--border)] bg-[var(--surface)]/50 backdrop-blur-sm p-[20px] shadow-sm transition hover:border-[var(--muted-2)]">
        <span class="text-[13px] font-semibold tracking-wide text-[var(--muted)]">{{ item.label }}</span>
        <strong class="text-4xl font-black tracking-tight transition-transform group-hover:scale-105 origin-left">{{ item.value }}</strong>
      </div>
    </section>

    <section class="mb-8 flex items-center justify-between gap-4 max-[760px]:flex-col max-[760px]:items-stretch">
      <label class="group flex h-12 min-w-[320px] flex-1 items-center gap-3 rounded-xl border border-[var(--border)] bg-[var(--surface)]/60 backdrop-blur-md px-4 text-[var(--muted)] shadow-sm transition focus-within:border-[var(--accent)] focus-within:ring-1 focus-within:ring-[var(--accent)] focus-within:shadow-[var(--accent)]/10 max-[760px]:min-w-0">
        <svg class="size-[20px] transition-colors group-focus-within:text-[var(--accent)]" viewBox="0 0 24 24" aria-hidden="true"><path d="m21 21-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z" /></svg>
        <input v-model="search" class="w-full border-0 bg-transparent text-[var(--text)] font-medium outline-none placeholder:text-[var(--muted-2)] placeholder:font-normal" type="search" placeholder="Пошук за назвою або описом..." />
      </label>

      <div class="inline-flex items-center gap-1 rounded-lg border border-[var(--border)] bg-[var(--surface)] p-1 max-[760px]:w-full max-[760px]:overflow-x-auto" aria-label="Рівень складності">
        <button
          v-for="level in levels"
          :key="level.key"
          type="button"
          :class="[
            'min-h-[34px] rounded-md border-0 px-3 text-[13px] font-bold transition',
            selectedLevel === level.key ? 'bg-[var(--accent-soft)] text-[var(--accent-strong)]' : 'text-[var(--muted)] hover:bg-[var(--surface-2)] hover:text-[var(--text)]',
          ]"
          @click="selectedLevel = level.key"
        >
          {{ level.label }}
        </button>
      </div>
    </section>

    <div v-if="store.loading" class="grid grid-cols-2 gap-3.5 max-[1100px]:grid-cols-1">
      <div v-for="i in 6" :key="i" class="h-[156px] animate-pulse rounded-lg border border-[var(--border)] bg-[linear-gradient(90deg,var(--surface)_0%,var(--surface-2)_45%,var(--surface)_100%)] bg-[length:220%_100%]" />
    </div>

    <template v-else>
      <div v-if="filtered.length" class="grid grid-cols-2 gap-3.5 max-[1100px]:grid-cols-1">
        <ExerciseCard
          v-for="exercise in filtered"
          :key="exercise.id"
          :exercise="exercise"
          :progress="progressByExercise.get(exercise.id)"
          :compact="settings.compactList"
          :show-description="settings.showDescriptions"
          :level-label="levelNames[exercise.level]"
        />
      </div>

      <div v-else class="flex min-h-[260px] flex-col items-center justify-center rounded-lg border border-dashed border-[var(--border)] p-6 text-center">
        <span class="mb-3.5 inline-flex size-11 items-center justify-center rounded-lg bg-[var(--surface-2)] text-[var(--muted)]">
          <svg class="size-[22px]" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h12M4 17h8" /></svg>
        </span>
        <h2 class="mb-2 text-lg font-extrabold">Нічого не знайдено</h2>
        <p class="m-0 max-w-[360px] text-sm leading-6 text-[var(--muted)]">Спробуй інший рівень або очисти пошук.</p>
      </div>
    </template>
  </div>
</template>
