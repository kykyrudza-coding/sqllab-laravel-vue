<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useMessage } from 'naive-ui'
import { useExercisesStore } from '../stores/exercises'

const router = useRouter()
const message = useMessage()
const store = useExercisesStore()

const title = ref('')
const level = ref('basic')
const description = ref('')
const schemaSql = ref(`CREATE TABLE employees (
  id INTEGER PRIMARY KEY,
  name TEXT NOT NULL,
  department TEXT NOT NULL,
  salary INTEGER NOT NULL
);`)
const seedSql = ref(`INSERT INTO employees (id, name, department, salary) VALUES
  (1, 'Alice', 'Engineering', 75000),
  (2, 'Bob', 'Marketing', 45000),
  (3, 'Carol', 'HR', 52000);`)
const expectedResult = ref('')
const hints = ref('')
const loading = ref(false)

const levelOptions = [
  { key: 'basic', label: 'Базовий' },
  { key: 'intermediate', label: 'Середній' },
  { key: 'advanced', label: 'Просунутий' },
]

const inputClass = 'w-full rounded-lg border border-[var(--border)] bg-[var(--surface)] px-3 py-3 text-[var(--text)] outline-none transition placeholder:text-[var(--muted-2)] focus:border-[color-mix(in_srgb,var(--accent)_55%,var(--border))] focus:shadow-[0_0_0_3px_var(--accent-soft)]'

const codeClass = 'w-full resize-y rounded-lg border border-[var(--border)] bg-[#101820] px-3 py-3 font-mono text-[13px] leading-6 text-[#e8eef8] outline-none transition placeholder:text-slate-500 focus:border-[color-mix(in_srgb,var(--accent)_55%,var(--border))] focus:shadow-[0_0_0_3px_var(--accent-soft)]'

function parseExpectedResult() {
  const raw = expectedResult.value.trim()
  if (!raw) return null

  const parsed = JSON.parse(raw)
  if (!Array.isArray(parsed)) {
    throw new Error('Очікуваний результат має бути JSON-масивом рядків.')
  }

  return parsed
}

async function submit() {
  if (!title.value.trim() || !description.value.trim() || !schemaSql.value.trim()) {
    message.error('Заповни назву, опис і SQL-схему.')
    return
  }

  loading.value = true
  try {
    const exercise = await store.create({
      title: title.value.trim(),
      level: level.value,
      description: description.value.trim(),
      schema_sql: schemaSql.value.trim(),
      seed_sql: seedSql.value.trim() || null,
      expected_result: parseExpectedResult(),
      hints: hints.value
        .split('\n')
        .map((item) => item.trim())
        .filter(Boolean),
    })

    message.success('Завдання створено')
    await router.push(`/exercises/${exercise.id}`)
  } catch (e) {
    if (e instanceof SyntaxError) {
      message.error('Очікуваний результат має бути валідним JSON.')
      return
    }
    message.error(e.response?.data?.message ?? e.message ?? 'Не вдалося створити завдання')
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="mx-auto h-full max-w-[1040px] overflow-y-auto p-[34px] max-[760px]:p-[22px_16px]">
    <section class="mb-6 flex min-h-[126px] items-end">
      <div>
        <p class="mb-2 text-xs font-extrabold uppercase tracking-[0.08em] text-[var(--accent)]">Нове завдання</p>
        <h1 class="mb-2.5 text-[clamp(32px,5vw,52px)] font-extrabold leading-none tracking-normal">Створити SQL-вправу</h1>
        <p class="m-0 max-w-[720px] text-base leading-7 text-[var(--muted)]">
          Опиши задачу, додай SQLite-схему, тестові дані і за бажанням очікуваний результат.
        </p>
      </div>
    </section>

    <form class="grid gap-4" @submit.prevent="submit">
      <section class="rounded-lg border border-[var(--border)] bg-[var(--surface)] p-[22px]">
        <div class="mb-[18px]">
          <h2 class="mb-1.5 text-lg font-extrabold leading-tight">Основне</h2>
          <p class="m-0 text-sm leading-6 text-[var(--muted)]">Ці поля видно у списку завдань і на сторінці вправи.</p>
        </div>

        <label class="mb-4 grid gap-2">
          <span class="text-[13px] font-extrabold">Назва</span>
          <input v-model="title" :class="`${inputClass} h-11 py-0`" type="text" placeholder="Наприклад: JOIN з відділами" />
        </label>

        <label class="mb-4 grid gap-2">
          <span class="text-[13px] font-extrabold">Опис</span>
          <textarea
            v-model="description"
            :class="inputClass"
            rows="5"
            placeholder="Наприклад: Виведи name співробітника і назву його department. Можна використовувати **жирний текст** і `код`."
          />
        </label>

        <div class="grid gap-2">
          <span class="text-[13px] font-extrabold">Рівень</span>
          <div class="inline-flex w-fit items-center gap-1 rounded-lg border border-[var(--border)] bg-[var(--surface)] p-1 max-[760px]:w-full max-[760px]:overflow-x-auto">
            <button
              v-for="item in levelOptions"
              :key="item.key"
              type="button"
              :class="['min-h-[34px] rounded-md px-3 text-[13px] font-bold', level === item.key ? 'bg-[var(--accent-soft)] text-[var(--accent-strong)]' : 'text-[var(--muted)] hover:bg-[var(--surface-2)]']"
              @click="level = item.key"
            >
              {{ item.label }}
            </button>
          </div>
        </div>
      </section>

      <section class="rounded-lg border border-[var(--border)] bg-[var(--surface)] p-[22px]">
        <div class="mb-[18px]">
          <h2 class="mb-1.5 text-lg font-extrabold leading-tight">Дані</h2>
          <p class="m-0 text-sm leading-6 text-[var(--muted)]">Схема і seed SQL виконуються у SQLite sandbox перед запуском запиту.</p>
        </div>

        <label class="mb-4 grid gap-2">
          <span class="text-[13px] font-extrabold">SQL-схема</span>
          <textarea v-model="schemaSql" :class="codeClass" rows="8" spellcheck="false" />
        </label>

        <label class="grid gap-2">
          <span class="text-[13px] font-extrabold">Seed SQL</span>
          <textarea v-model="seedSql" :class="codeClass" rows="8" spellcheck="false" />
        </label>
      </section>

      <section class="rounded-lg border border-[var(--border)] bg-[var(--surface)] p-[22px]">
        <div class="mb-[18px]">
          <h2 class="mb-1.5 text-lg font-extrabold leading-tight">Перевірка і підказки</h2>
          <p class="m-0 text-sm leading-6 text-[var(--muted)]">Очікуваний результат можна залишити порожнім, тоді запити просто виконуватимуться.</p>
        </div>

        <label class="mb-4 grid gap-2">
          <span class="text-[13px] font-extrabold">Очікуваний результат JSON</span>
          <textarea
            v-model="expectedResult"
            :class="codeClass"
            rows="6"
            spellcheck="false"
            placeholder='[{"name":"Alice","department":"Engineering"}]'
          />
        </label>

        <label class="grid gap-2">
          <span class="text-[13px] font-extrabold">Підказки, кожна з нового рядка</span>
          <textarea
            v-model="hints"
            :class="inputClass"
            rows="5"
            placeholder="Почни з SELECT потрібних колонок&#10;Додай JOIN ... ON ..."
          />
        </label>
      </section>

      <div class="sticky bottom-0 flex justify-end gap-2.5 bg-[var(--bg)] pt-4 pb-1">
        <button type="button" class="inline-flex min-h-[38px] items-center justify-center rounded-lg border border-[var(--border)] bg-[var(--surface)] px-4 text-sm font-bold text-[var(--text)] hover:bg-[var(--surface-2)]" @click="router.push('/exercises')">
          Скасувати
        </button>
        <button type="submit" class="inline-flex min-h-[38px] items-center justify-center rounded-lg border border-[var(--accent)] bg-[var(--accent)] px-4 text-sm font-bold text-white hover:border-[var(--accent-strong)] hover:bg-[var(--accent-strong)] disabled:cursor-not-allowed disabled:opacity-55" :disabled="loading">
          {{ loading ? 'Створюємо...' : 'Створити завдання' }}
        </button>
      </div>
    </form>
  </div>
</template>
