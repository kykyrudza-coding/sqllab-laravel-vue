<script setup>
import { useSettingsStore } from '../stores/settings'

const settings = useSettingsStore()

const levels = [
  { key: 'all', label: 'Усі' },
  { key: 'basic', label: 'Базові' },
  { key: 'intermediate', label: 'Середні' },
  { key: 'advanced', label: 'Просунуті' },
]
</script>

<template>
  <div class="mx-auto h-full max-w-[1040px] overflow-y-auto p-[34px] max-[760px]:p-[22px_16px]">
    <section class="mb-6 flex min-h-[126px] items-end">
      <div>
        <p class="mb-2 text-xs font-extrabold uppercase tracking-[0.08em] text-[var(--accent)]">Налаштування</p>
        <h1 class="mb-2.5 text-[clamp(32px,5vw,52px)] font-extrabold leading-none tracking-normal">Робочий простір</h1>
        <p class="m-0 max-w-[720px] text-base leading-7 text-[var(--muted)]">
          Мінімальні персональні параметри зберігаються локально в браузері.
        </p>
      </div>
    </section>

    <section class="grid gap-4">
      <article class="flex items-center justify-between gap-6 rounded-lg border border-[var(--border)] bg-[var(--surface)] p-5 max-[760px]:flex-col max-[760px]:items-stretch">
        <div>
          <h2 class="mb-1.5 text-xl font-extrabold leading-tight">Тема</h2>
          <p class="m-0 text-sm leading-6 text-[var(--muted)]">Світла тема для навчання вдень або темна для роботи вночі.</p>
        </div>
        <div class="inline-flex w-fit items-center gap-1 rounded-lg border border-[var(--border)] bg-[var(--surface)] p-1">
          <button
            type="button"
            :class="['min-h-[34px] rounded-md px-3 text-[13px] font-bold', settings.theme === 'light' ? 'bg-[var(--accent-soft)] text-[var(--accent-strong)]' : 'text-[var(--muted)] hover:bg-[var(--surface-2)]']"
            @click="settings.setTheme('light')"
          >
            Світла
          </button>
          <button
            type="button"
            :class="['min-h-[34px] rounded-md px-3 text-[13px] font-bold', settings.theme === 'dark' ? 'bg-[var(--accent-soft)] text-[var(--accent-strong)]' : 'text-[var(--muted)] hover:bg-[var(--surface-2)]']"
            @click="settings.setTheme('dark')"
          >
            Темна
          </button>
        </div>
      </article>

      <article class="flex items-center justify-between gap-6 rounded-lg border border-[var(--border)] bg-[var(--surface)] p-5 max-[760px]:flex-col max-[760px]:items-stretch">
        <div>
          <h2 class="mb-1.5 text-xl font-extrabold leading-tight">Компактний список</h2>
          <p class="m-0 text-sm leading-6 text-[var(--muted)]">Менше вертикального простору у картках завдань.</p>
        </div>
        <label class="relative h-[30px] w-[54px] shrink-0">
          <input v-model="settings.compactList" class="peer absolute opacity-0" type="checkbox" />
          <span class="absolute inset-0 cursor-pointer rounded-full border border-[var(--border)] bg-[var(--surface-3)] after:absolute after:top-1 after:left-1 after:size-5 after:rounded-full after:bg-[var(--surface)] after:shadow-md after:transition peer-checked:border-[var(--accent)] peer-checked:bg-[var(--accent)] peer-checked:after:translate-x-6" />
        </label>
      </article>

      <article class="flex items-center justify-between gap-6 rounded-lg border border-[var(--border)] bg-[var(--surface)] p-5 max-[760px]:flex-col max-[760px]:items-stretch">
        <div>
          <h2 class="mb-1.5 text-xl font-extrabold leading-tight">Описи в списку</h2>
          <p class="m-0 text-sm leading-6 text-[var(--muted)]">Показувати короткий опис кожної вправи у загальному списку.</p>
        </div>
        <label class="relative h-[30px] w-[54px] shrink-0">
          <input v-model="settings.showDescriptions" class="peer absolute opacity-0" type="checkbox" />
          <span class="absolute inset-0 cursor-pointer rounded-full border border-[var(--border)] bg-[var(--surface-3)] after:absolute after:top-1 after:left-1 after:size-5 after:rounded-full after:bg-[var(--surface)] after:shadow-md after:transition peer-checked:border-[var(--accent)] peer-checked:bg-[var(--accent)] peer-checked:after:translate-x-6" />
        </label>
      </article>

      <article class="flex items-center justify-between gap-6 rounded-lg border border-[var(--border)] bg-[var(--surface)] p-5 max-[760px]:flex-col max-[760px]:items-stretch">
        <div>
          <h2 class="mb-1.5 text-xl font-extrabold leading-tight">Рівень за замовчуванням</h2>
          <p class="m-0 text-sm leading-6 text-[var(--muted)]">Фільтр, який відкривається на сторінці завдань.</p>
        </div>
        <div class="inline-flex w-fit flex-wrap items-center gap-1 rounded-lg border border-[var(--border)] bg-[var(--surface)] p-1 max-[760px]:w-full">
          <button
            v-for="level in levels"
            :key="level.key"
            type="button"
            :class="['min-h-[34px] rounded-md px-3 text-[13px] font-bold', settings.defaultLevel === level.key ? 'bg-[var(--accent-soft)] text-[var(--accent-strong)]' : 'text-[var(--muted)] hover:bg-[var(--surface-2)]']"
            @click="settings.defaultLevel = level.key"
          >
            {{ level.label }}
          </button>
        </div>
      </article>
    </section>
  </div>
</template>
