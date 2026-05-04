<script setup>
import { ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useMessage } from 'naive-ui'
import { useAuthStore } from '../stores/auth'

const auth = useAuthStore()
const route = useRoute()
const router = useRouter()
const message = useMessage()

const email = ref('')
const password = ref('')
const loading = ref(false)

const inputClass = 'h-11 w-full rounded-lg border border-[var(--border)] bg-[var(--surface)] px-3 text-[var(--text)] outline-none transition placeholder:text-[var(--muted-2)] focus:border-[color-mix(in_srgb,var(--accent)_55%,var(--border))] focus:shadow-[0_0_0_3px_var(--accent-soft)]'

async function submit() {
  if (!email.value || !password.value) return
  loading.value = true
  try {
    await auth.login(email.value, password.value)
    router.push(route.query.redirect || '/exercises')
  } catch (e) {
    message.error(e.response?.data?.message ?? 'Невірний email або пароль')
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

    <section class="w-full max-w-[440px] rounded-lg border border-[var(--border)] bg-[var(--surface)] p-7 shadow-2xl shadow-slate-900/10">
      <div class="mb-[22px]">
        <p class="mb-2 text-xs font-extrabold uppercase tracking-[0.08em] text-[var(--accent)]">Вхід</p>
        <h1 class="mb-2.5 text-3xl font-extrabold leading-tight">Повернення до практики</h1>
        <p class="m-0 text-sm leading-6 text-[var(--muted)]">Відкрий список вправ, продовжуй спроби і створюй власні SQL-завдання.</p>
      </div>

      <form class="grid gap-4" @submit.prevent="submit">
        <label class="grid gap-2">
          <span class="text-[13px] font-extrabold">Email</span>
          <input v-model="email" :class="inputClass" type="email" placeholder="you@example.com" autocomplete="email" />
        </label>

        <label class="grid gap-2">
          <span class="text-[13px] font-extrabold">Пароль</span>
          <input v-model="password" :class="inputClass" type="password" placeholder="Ваш пароль" autocomplete="current-password" />
        </label>

        <button
          type="submit"
          class="inline-flex min-h-11 w-full items-center justify-center rounded-lg border border-[var(--accent)] bg-[var(--accent)] px-4 text-sm font-bold text-white transition hover:border-[var(--accent-strong)] hover:bg-[var(--accent-strong)] disabled:cursor-not-allowed disabled:opacity-55"
          :disabled="loading"
        >
          {{ loading ? 'Входимо...' : 'Увійти' }}
        </button>
      </form>

      <p class="mt-[18px] text-center text-sm leading-6 text-[var(--muted)]">
        Немає акаунту?
        <router-link to="/register" class="font-extrabold text-[var(--accent)]">Зареєструватись</router-link>
      </p>
    </section>
  </div>
</template>
