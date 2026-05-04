<script setup>
import { computed, onMounted, ref } from 'vue'
import api, { unwrapApiData } from '../api'
import { useAuthStore } from '../stores/auth'
import { useExercisesStore } from '../stores/exercises'

const auth = useAuthStore()
const exercises = useExercisesStore()
const progressRows = ref([])
const loading = ref(false)

const completed = computed(() => progressRows.value.filter((row) => row.status === 'completed'))
const inProgress = computed(() => progressRows.value.filter((row) => row.status !== 'completed'))
const ownExercises = computed(() => exercises.list.filter((exercise) => exercise.is_owner))

const completionRate = computed(() => {
  if (!exercises.list.length) return 0
  return Math.round((completed.value.length / exercises.list.length) * 100)
})

const recentRows = computed(() =>
  [...progressRows.value]
    .sort((a, b) => String(b.completed_at || '').localeCompare(String(a.completed_at || '')))
    .slice(0, 5)
)

const exerciseById = computed(() => {
  const map = new Map()
  for (const exercise of exercises.list) map.set(exercise.id, exercise)
  return map
})

const joinedAt = computed(() => {
  if (!auth.user?.created_at) return 'Нещодавно'
  return new Intl.DateTimeFormat('uk-UA', { day: '2-digit', month: 'long', year: 'numeric' }).format(new Date(auth.user.created_at))
})

async function loadProfile() {
  loading.value = true
  try {
    const [{ data }] = await Promise.all([
      api.get('/api/progress'),
      exercises.fetchAll(),
    ])
    progressRows.value = unwrapApiData(data)
  } finally {
    loading.value = false
  }
}

onMounted(loadProfile)
</script>

<template>
  <div class="h-full overflow-y-auto p-[34px] max-[760px]:p-[22px_16px]">
    <section class="mb-8 flex items-center gap-6">
      <div class="relative">
        <div class="absolute -inset-1 rounded-full bg-[var(--accent)]/20 blur-md opacity-0 transition duration-500 hover:opacity-100"></div>
        <div class="relative inline-flex size-[84px] items-center justify-center rounded-full border-2 border-[var(--surface)] bg-gradient-to-br from-[var(--accent)] to-[var(--info)] text-3xl font-black text-white shadow-lg">
          {{ auth.user?.name?.charAt(0)?.toUpperCase() ?? '?' }}
        </div>
      </div>
      <div>
        <p class="mb-2 text-xs font-extrabold uppercase tracking-[0.1em] text-[var(--accent)] drop-shadow-sm">Профіль</p>
        <h1 class="mb-2.5 text-[clamp(32px,5vw,52px)] font-black leading-none tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-[var(--text)] to-[var(--muted)]">{{ auth.user?.name || 'Користувач' }}</h1>
        <p class="m-0 max-w-[720px] text-lg leading-relaxed text-[var(--muted)]">{{ auth.user?.email }} · з {{ joinedAt }}</p>
      </div>
    </section>

    <section class="mb-8 grid grid-cols-4 gap-4 max-[760px]:grid-cols-2">
      <div class="group flex min-h-[100px] flex-col justify-between rounded-xl border border-[var(--border)] bg-[var(--surface)]/50 backdrop-blur-sm p-[20px] shadow-sm transition hover:border-[var(--muted-2)]">
        <span class="text-[13px] font-semibold tracking-wide text-[var(--muted)]">Виконано</span>
        <strong class="text-4xl font-black tracking-tight transition-transform group-hover:scale-105 origin-left">{{ completed.length }}</strong>
      </div>
      <div class="group flex min-h-[100px] flex-col justify-between rounded-xl border border-[var(--border)] bg-[var(--surface)]/50 backdrop-blur-sm p-[20px] shadow-sm transition hover:border-[var(--muted-2)]">
        <span class="text-[13px] font-semibold tracking-wide text-[var(--muted)]">У роботі</span>
        <strong class="text-4xl font-black tracking-tight transition-transform group-hover:scale-105 origin-left">{{ inProgress.length }}</strong>
      </div>
      <div class="group flex min-h-[100px] flex-col justify-between rounded-xl border border-[var(--border)] bg-[var(--surface)]/50 backdrop-blur-sm p-[20px] shadow-sm transition hover:border-[var(--muted-2)]">
        <span class="text-[13px] font-semibold tracking-wide text-[var(--muted)]">Мої завдання</span>
        <strong class="text-4xl font-black tracking-tight transition-transform group-hover:scale-105 origin-left">{{ ownExercises.length }}</strong>
      </div>
      <div class="group flex min-h-[100px] flex-col justify-between rounded-xl border border-[var(--border)] bg-[var(--surface)]/50 backdrop-blur-sm p-[20px] shadow-sm transition hover:border-[var(--muted-2)]">
        <span class="text-[13px] font-semibold tracking-wide text-[var(--muted)]">Прогрес</span>
        <strong class="text-4xl font-black tracking-tight transition-transform group-hover:scale-105 origin-left">{{ completionRate }}%</strong>
      </div>
    </section>

    <section class="grid grid-cols-[minmax(0,1.1fr)_minmax(320px,0.9fr)] gap-6 max-[1100px]:grid-cols-1">
      <article class="rounded-xl border border-[var(--border)] bg-[var(--surface)]/60 backdrop-blur-md p-[26px] shadow-sm">
        <div class="mb-5">
          <h2 class="mb-1.5 text-xl font-black tracking-tight text-[var(--text)]">Остання активність</h2>
          <p class="m-0 text-sm leading-6 text-[var(--muted)]">Стан вправ, де були спроби або правильні відповіді.</p>
        </div>

        <div v-if="loading" class="grid gap-3">
          <div v-for="i in 3" :key="i" class="h-[64px] animate-pulse rounded-lg bg-[linear-gradient(90deg,var(--surface)_0%,var(--surface-2)_45%,var(--surface)_100%)] bg-[length:220%_100%]" />
        </div>

        <div v-else-if="recentRows.length" class="grid gap-3">
          <router-link
            v-for="row in recentRows"
            :key="row.exercise_id"
            :to="`/exercises/${row.exercise_id}`"
            class="group grid grid-cols-[12px_minmax(0,1fr)] items-center gap-4 rounded-lg border border-transparent bg-[var(--surface-2)]/50 p-3.5 transition hover:border-[var(--border)] hover:bg-[var(--surface)] hover:shadow-md"
          >
            <span :class="['size-2.5 rounded-full ring-2 ring-transparent transition-all group-hover:ring-offset-1 group-hover:ring-offset-[var(--surface)]', row.status === 'completed' ? 'bg-[var(--success)] group-hover:ring-[var(--success)]' : 'bg-[var(--warning)] group-hover:ring-[var(--warning)]']" />
            <div class="min-w-0">
              <strong class="block overflow-hidden text-ellipsis whitespace-nowrap text-[15px] font-bold text-[var(--text)] transition group-hover:text-[var(--accent)]">{{ exerciseById.get(row.exercise_id)?.title || `Завдання #${row.exercise_id}` }}</strong>
              <span class="mt-0.5 block text-xs font-medium text-[var(--muted)]">{{ row.attempts_count }} спроб · {{ row.status === 'completed' ? 'виконано' : 'у роботі' }}</span>
            </div>
          </router-link>
        </div>

        <div v-else class="flex min-h-40 flex-col items-center justify-center rounded-xl border border-dashed border-[var(--border)] bg-[var(--surface-2)]/30 p-6 text-center">
          <h2 class="mb-2 text-lg font-bold">Активності ще немає</h2>
          <p class="m-0 max-w-[360px] text-sm leading-6 text-[var(--muted)]">Відкрий будь-яке завдання і запусти перший SQL-запит.</p>
        </div>
      </article>

      <article class="rounded-xl border border-[var(--border)] bg-[var(--surface)]/60 backdrop-blur-md p-[26px] shadow-sm">
        <div class="mb-5">
          <h2 class="mb-1.5 text-xl font-black tracking-tight text-[var(--text)]">Власні завдання</h2>
          <p class="m-0 text-sm leading-6 text-[var(--muted)]">Вправи, створені з цього акаунту.</p>
        </div>

        <div v-if="ownExercises.length" class="mb-5 grid gap-3">
          <router-link
            v-for="exercise in ownExercises.slice(0, 5)"
            :key="exercise.id"
            :to="`/exercises/${exercise.id}`"
            class="group grid grid-cols-[12px_minmax(0,1fr)] items-center gap-4 rounded-lg border border-transparent bg-[var(--surface-2)]/50 p-3.5 transition hover:border-[var(--border)] hover:bg-[var(--surface)] hover:shadow-md"
          >
            <span class="size-2.5 rounded-full bg-[var(--info)] ring-2 ring-transparent transition-all group-hover:ring-[var(--info)] group-hover:ring-offset-1 group-hover:ring-offset-[var(--surface)]" />
            <div class="min-w-0">
              <strong class="block overflow-hidden text-ellipsis whitespace-nowrap text-[15px] font-bold text-[var(--text)] transition group-hover:text-[var(--accent)]">{{ exercise.title }}</strong>
              <span class="mt-0.5 block text-xs font-medium text-[var(--muted)]">{{ exercise.level }}</span>
            </div>
          </router-link>
        </div>

        <div v-else class="mb-5 flex min-h-40 flex-col items-center justify-center rounded-xl border border-dashed border-[var(--border)] bg-[var(--surface-2)]/30 p-6 text-center">
          <h2 class="mb-2 text-lg font-bold">Поки порожньо</h2>
          <p class="m-0 max-w-[360px] text-sm leading-6 text-[var(--muted)]">Створи першу вправу зі своєю схемою і seed SQL.</p>
        </div>

        <router-link to="/exercises/new" class="inline-flex min-h-[42px] w-full items-center justify-center rounded-lg border border-[var(--border)] bg-[var(--surface)] px-4 text-sm font-bold text-[var(--text)] shadow-sm transition hover:border-[var(--muted-2)] hover:bg-[var(--surface-2)]">
          Створити завдання
        </router-link>
      </article>
    </section>
  </div>
</template>
