<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useMessage } from 'naive-ui'
import { useAuthStore } from '../stores/auth'

const auth = useAuthStore()
const router = useRouter()
const message = useMessage()

const name = ref('')
const email = ref('')
const password = ref('')
const password_confirmation = ref('')
const loading = ref(false)

const inputClass = 'h-11 w-full rounded-lg border border-[var(--border)] bg-[var(--surface)] px-3 text-[var(--text)] outline-none transition placeholder:text-[var(--muted-2)] focus:border-[color-mix(in_srgb,var(--accent)_55%,var(--border))] focus:shadow-[0_0_0_3px_var(--accent-soft)]'

async function submit() {
  loading.value = true
  try {
    await auth.register(name.value, email.value, password.value, password_confirmation.value)
    router.push('/exercises')
  } catch (e) {
    const errors = e.response?.data?.errors
    const first = errors ? Object.values(errors).flat()[0] : (e.response?.data?.message ?? 'Помилка реєстрації')
    message.error(first)
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="relative grid min-h-screen place-items-center bg-[var(--bg)] px-6 py-20 text-[var(--text)]">
    <router-link to="/" class="absolute top-6 left-7 inline-flex items-center gap-2.5 text-[var(--text)]">
      <span class="inline-flex size-8 items-center justify-center rounded-lg border border-[var(--border)] bg-[var(--surface)] text-[var(--accent)] shadow-sm">
        <svg class="size-[18px]" viewBox="0 0 24 24" aria-hidden="true">
          <path d="M4 7h16M4 12h16M4 17h10" />
        </svg>
      </span>
      <span class="text-[17px] font-extrabold">SQL<span class="text-[var(--accent)]">ab</span></span>
    </router-link>

    <section class="w-full max-w-[560px] rounded-lg border border-[var(--border)] bg-[var(--surface)] p-7 shadow-2xl shadow-slate-900/10 max-[760px]:p-[22px]">
      <div class="mb-[22px]">
        <p class="mb-2 text-xs font-extrabold uppercase tracking-[0.08em] text-[var(--accent)]">Реєстрація</p>
        <h1 class="mb-2.5 text-3xl font-extrabold leading-tight">Створити кабінет SQLab</h1>
        <p class="m-0 text-sm leading-6 text-[var(--muted)]">Після реєстрації відкриється список вправ, профіль і форма створення власних завдань.</p>
      </div>

      <form class="grid gap-4" @submit.prevent="submit">
        <label class="grid gap-2">
          <span class="text-[13px] font-extrabold">Ім'я</span>
          <input v-model="name" :class="inputClass" type="text" placeholder="Ваше ім'я" autocomplete="name" />
        </label>

        <label class="grid gap-2">
          <span class="text-[13px] font-extrabold">Email</span>
          <input v-model="email" :class="inputClass" type="email" placeholder="you@example.com" autocomplete="email" />
        </label>

        <div class="grid grid-cols-2 gap-3.5 max-[760px]:grid-cols-1">
          <label class="grid gap-2">
            <span class="text-[13px] font-extrabold">Пароль</span>
            <input v-model="password" :class="inputClass" type="password" placeholder="Мінімум 8 символів" autocomplete="new-password" />
          </label>

          <label class="grid gap-2">
            <span class="text-[13px] font-extrabold">Підтвердження</span>
            <input v-model="password_confirmation" :class="inputClass" type="password" placeholder="Повторіть пароль" autocomplete="new-password" />
          </label>
        </div>

        <button
          type="submit"
          class="inline-flex min-h-11 w-full items-center justify-center rounded-lg border border-[var(--accent)] bg-[var(--accent)] px-4 text-sm font-bold text-white transition hover:border-[var(--accent-strong)] hover:bg-[var(--accent-strong)] disabled:cursor-not-allowed disabled:opacity-55"
          :disabled="loading"
        >
          {{ loading ? 'Створюємо...' : 'Зареєструватись' }}
        </button>
      </form>

      <p class="mt-[18px] text-center text-sm leading-6 text-[var(--muted)]">
        Вже є акаунт?
        <router-link to="/login" class="font-extrabold text-[var(--accent)]">Увійти</router-link>
      </p>
    </section>
  </div>
</template>
