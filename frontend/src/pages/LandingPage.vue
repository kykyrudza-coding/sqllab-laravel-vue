<script setup>
import { computed } from 'vue'
import { useRouter } from 'vue-router'
import heroImage from '../assets/hero.png'
import { useAuthStore } from '../stores/auth'
import { useSettingsStore } from '../stores/settings'

const router = useRouter()
const auth = useAuthStore()
const settings = useSettingsStore()

const primaryTarget = computed(() => (auth.isAuthenticated() ? '/exercises' : '/register'))

const metrics = [
  { value: '7+', label: 'готових вправ' },
  { value: '3', label: 'рівні складності' },
  { value: 'AI', label: 'аналіз плану' },
]

const workflow = [
  {
    title: 'Обери завдання',
    text: 'Фільтруй вправи за рівнем, бач прогрес і швидко переходь до наступної задачі.',
  },
  {
    title: 'Напиши SQL',
    text: 'Запускай SELECT-запити у sandbox, отримуй таблицю результатів і перевірку відповіді.',
  },
  {
    title: 'Розбери план',
    text: 'AI показує вузькі місця, індекси та конкретні кроки оптимізації без полотна markdown.',
  },
]

const actionBase = 'inline-flex min-h-[38px] items-center justify-center gap-2 rounded-lg border px-4 text-sm font-bold leading-none transition'
const primaryAction = `${actionBase} border-[var(--accent)] bg-[var(--accent)] text-white hover:border-[var(--accent-strong)] hover:bg-[var(--accent-strong)]`
const secondaryAction = `${actionBase} border-[var(--border)] bg-[var(--surface)] text-[var(--text)] hover:bg-[var(--surface-2)]`
const badgeBase = 'inline-flex min-h-7 items-center rounded-full px-2.5 text-xs font-extrabold'
</script>

<template>
  <div class="min-h-screen bg-[var(--bg)] text-[var(--text)]">
    <header
      class="sticky top-0 z-20 grid min-h-[72px] grid-cols-[auto_1fr_auto] items-center gap-6 border-b border-[color-mix(in_srgb,var(--border)_72%,transparent)] bg-[color-mix(in_srgb,var(--bg)_86%,transparent)] px-[clamp(18px,4vw,48px)] backdrop-blur max-[760px]:grid-cols-[auto_auto] max-[760px]:gap-3"
    >
      <button class="inline-flex items-center gap-2.5 bg-transparent p-0 text-[var(--text)]" type="button" @click="router.push('/')">
        <span class="inline-flex size-8 items-center justify-center rounded-lg border border-[var(--border)] bg-[var(--surface)] text-[var(--accent)] shadow-sm">
          <svg class="size-[18px]" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M4 7h16M4 12h16M4 17h10" />
          </svg>
        </span>
        <span class="text-[17px] font-extrabold tracking-normal">SQL<span class="text-[var(--accent)]">ab</span></span>
      </button>

      <nav
        class="justify-self-center rounded-full border border-[var(--border)] bg-[var(--surface)] p-1 max-[760px]:hidden"
        aria-label="Навігація лендінгу"
      >
        <a class="inline-flex min-h-8 items-center rounded-full px-3 text-[13px] font-bold text-[var(--muted)] hover:bg-[var(--surface-2)] hover:text-[var(--text)]" href="#practice">Практика</a>
        <a class="inline-flex min-h-8 items-center rounded-full px-3 text-[13px] font-bold text-[var(--muted)] hover:bg-[var(--surface-2)] hover:text-[var(--text)]" href="#ai">AI-аналіз</a>
        <a class="inline-flex min-h-8 items-center rounded-full px-3 text-[13px] font-bold text-[var(--muted)] hover:bg-[var(--surface-2)] hover:text-[var(--text)]" href="#builder">Конструктор</a>
      </nav>

      <div class="flex items-center gap-2.5">
        <button
          class="inline-flex size-[38px] items-center justify-center rounded-lg border border-[var(--border)] bg-[var(--surface)] text-[var(--muted)] transition hover:bg-[var(--surface-2)] hover:text-[var(--text)]"
          type="button"
          :aria-label="settings.isDark ? 'Увімкнути світлу тему' : 'Увімкнути темну тему'"
          @click="settings.toggleTheme()"
        >
          <svg v-if="settings.isDark" class="size-4" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.36-6.36-1.42 1.42M7.05 16.95l-1.41 1.41m12.72 0-1.42-1.41M7.05 7.05 5.64 5.64" />
            <circle cx="12" cy="12" r="4" />
          </svg>
          <svg v-else class="size-4" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M21 12.79A8.5 8.5 0 1 1 11.21 3 6.7 6.7 0 0 0 21 12.79Z" />
          </svg>
        </button>
        <router-link v-if="!auth.isAuthenticated()" to="/login" class="inline-flex min-h-[38px] items-center rounded-lg px-3 text-sm font-bold text-[var(--muted)] transition hover:bg-[var(--surface-2)] hover:text-[var(--text)] max-[760px]:hidden">
          Увійти
        </router-link>
        <router-link :to="primaryTarget" :class="primaryAction">
          {{ auth.isAuthenticated() ? 'До кабінету' : 'Почати' }}
        </router-link>
      </div>
    </header>

    <section
      class="relative flex min-h-[calc(100vh-138px)] items-center overflow-hidden border-b border-[var(--border)] bg-[var(--surface)] bg-[image:var(--landing-asset)] bg-[length:min(240px,20vw)] bg-[position:right_5%_top_12%] bg-no-repeat px-[clamp(18px,4vw,48px)] py-[clamp(42px,7vw,86px)] max-[1100px]:block max-[1100px]:bg-[length:190px] max-[1100px]:bg-[position:right_28px_top_40px] max-[760px]:min-h-0 max-[760px]:bg-[length:128px] max-[760px]:bg-[position:right_12px_top_28px] max-[760px]:px-4 max-[760px]:py-11"
      :style="{ '--landing-asset': `url(${heroImage})` }"
    >
      <div class="relative z-10 max-w-[700px]">
        <p class="mb-2 text-xs font-extrabold uppercase tracking-[0.08em] text-[var(--accent)]">SQL-тренажер для практики</p>
        <h1 class="mb-5 text-[clamp(58px,10vw,124px)] font-extrabold leading-[0.9] tracking-normal max-[760px]:text-[64px]">SQLab</h1>
        <p class="mb-7 max-w-[620px] text-[clamp(17px,2vw,21px)] leading-[1.6] text-[var(--muted)]">
          Вчись SQL на реальних вправах: пиши запити, бач результат, отримуй підказки
          і розбирай продуктивність через структурований AI-аналіз.
        </p>

        <div class="flex items-center gap-2.5 max-[760px]:flex-col max-[760px]:items-stretch">
          <router-link :to="primaryTarget" :class="`${primaryAction} min-h-[46px] px-5 text-[15px]`">
            {{ auth.isAuthenticated() ? 'Відкрити завдання' : 'Створити акаунт' }}
          </router-link>
          <a href="#practice" :class="`${secondaryAction} min-h-[46px] px-5 text-[15px]`">Подивитись процес</a>
        </div>

        <div class="mt-8 grid max-w-[520px] grid-cols-3 gap-2.5 max-[760px]:grid-cols-1">
          <div
            v-for="metric in metrics"
            :key="metric.label"
            class="flex min-h-[82px] flex-col justify-between rounded-lg border border-[var(--border)] bg-[color-mix(in_srgb,var(--surface)_84%,transparent)] p-4"
          >
            <strong class="text-[28px] leading-none">{{ metric.value }}</strong>
            <span class="text-[13px] font-bold text-[var(--muted)]">{{ metric.label }}</span>
          </div>
        </div>
      </div>

      <div class="pointer-events-none absolute top-[clamp(42px,7vw,86px)] right-[clamp(18px,4vw,48px)] bottom-[clamp(48px,7vw,84px)] z-0 min-h-[500px] w-[min(58vw,820px)] max-[1100px]:relative max-[1100px]:top-auto max-[1100px]:right-auto max-[1100px]:bottom-auto max-[1100px]:mt-9 max-[1100px]:min-h-[520px] max-[1100px]:w-full max-[760px]:grid max-[760px]:min-h-0 max-[760px]:gap-3">
        <div class="absolute inset-y-8 right-0 left-12 -z-10 rounded-lg border border-[color-mix(in_srgb,var(--accent)_30%,var(--border))] bg-[color-mix(in_srgb,var(--accent-soft)_52%,var(--surface))] max-[760px]:hidden" />

        <div class="absolute top-0 left-0 w-[min(420px,72%)] rounded-lg border border-[var(--border)] bg-[var(--surface)] p-[18px] shadow-2xl shadow-slate-900/15 max-[760px]:static max-[760px]:w-full">
          <div class="mb-4 flex gap-2">
            <span :class="`${badgeBase} bg-[var(--success-soft)] text-[var(--success)]`">Базовий</span>
            <span :class="`${badgeBase} bg-[var(--surface-2)] text-[var(--muted)]`">#01</span>
          </div>
          <h2 class="mb-2.5 text-2xl font-extrabold leading-tight">Фільтрація за зарплатою</h2>
          <p class="mb-4 text-sm leading-6 text-[var(--muted)]">Знайди name та salary усіх співробітників, зарплата яких перевищує 55 000.</p>
          <pre class="m-0 overflow-auto whitespace-pre-wrap rounded-lg border border-[var(--border)] bg-[var(--surface-2)] p-3 font-mono text-xs leading-5 text-[var(--muted)]">CREATE TABLE employees (
  id INTEGER PRIMARY KEY,
  name TEXT,
  salary INTEGER
);</pre>
        </div>

        <div class="absolute top-32 right-0 w-[min(560px,84%)] overflow-hidden rounded-lg border border-[var(--border)] bg-[#101820] text-[#e8eef8] shadow-2xl shadow-slate-900/20 max-[760px]:static max-[760px]:w-full">
          <div class="flex h-[38px] items-center gap-2 border-b border-white/10 px-3 text-xs text-[#9fb0c3]">
            <span class="size-2 rounded-full bg-rose-400" />
            <span class="size-2 rounded-full bg-amber-300" />
            <span class="size-2 rounded-full bg-emerald-400" />
            <strong class="ml-auto font-bold">query.sql</strong>
          </div>
          <pre class="m-0 min-h-44 whitespace-pre-wrap p-5 font-mono text-sm leading-7 max-[760px]:min-h-0 max-[760px]:text-xs"><code>SELECT name, salary
FROM employees
WHERE salary > 55000
ORDER BY salary DESC;</code></pre>
          <div class="grid grid-cols-[1fr_1fr_auto] items-center gap-2 border-t border-white/10 px-3.5 py-3 text-xs text-[#c9d6e2]">
            <span>Dave</span>
            <span>90000</span>
            <span class="rounded-full bg-emerald-400/15 px-2 py-1 font-extrabold text-emerald-400">Correct</span>
          </div>
        </div>

        <div class="absolute right-10 bottom-0 w-[min(390px,72%)] rounded-lg border border-[var(--border)] bg-[var(--surface)] p-4 shadow-2xl shadow-slate-900/15 max-[760px]:static max-[760px]:w-full">
          <span :class="`${badgeBase} mb-3 bg-[var(--info-soft)] text-[var(--info)]`">AI-аналіз</span>
          <strong class="mb-2 block font-mono text-sm text-[var(--text)]">SCAN employees</strong>
          <p class="m-0 text-[13px] leading-5 text-[var(--muted)]">Додай індекс на salary DESC, щоб прибрати повне сканування і тимчасове сортування.</p>
        </div>
      </div>
    </section>

    <section id="practice" class="border-b border-[var(--border)] px-[clamp(18px,4vw,48px)] py-[clamp(48px,7vw,82px)] max-[760px]:px-4 max-[760px]:py-10">
      <div class="max-w-[700px]">
        <p class="mb-2 text-xs font-extrabold uppercase tracking-[0.08em] text-[var(--accent)]">Процес навчання</p>
        <h2 class="mb-2 text-[32px] font-extrabold leading-tight">Від задачі до оптимізації в одному робочому просторі</h2>
      </div>

      <div class="mt-7 grid grid-cols-3 gap-3.5 max-[1100px]:grid-cols-1">
        <article v-for="(item, index) in workflow" :key="item.title" class="min-h-[230px] rounded-lg border border-[var(--border)] bg-[var(--surface)] p-[22px]">
          <span class="mb-11 block font-mono text-[13px] font-extrabold text-[var(--accent)]">{{ String(index + 1).padStart(2, '0') }}</span>
          <h3 class="mb-2.5 text-xl font-extrabold leading-tight">{{ item.title }}</h3>
          <p class="m-0 text-sm leading-6 text-[var(--muted)]">{{ item.text }}</p>
        </article>
      </div>
    </section>

    <section id="ai" class="grid grid-cols-[minmax(0,0.8fr)_minmax(360px,1fr)] items-center gap-[clamp(24px,5vw,72px)] border-b border-[var(--border)] bg-[var(--surface)] px-[clamp(18px,4vw,48px)] py-[clamp(48px,7vw,82px)] max-[1100px]:grid-cols-1 max-[760px]:px-4 max-[760px]:py-10">
      <div class="max-w-[700px]">
        <p class="mb-2 text-xs font-extrabold uppercase tracking-[0.08em] text-[var(--accent)]">AI-аналіз</p>
        <h2 class="mb-2 text-[32px] font-extrabold leading-tight">Відповідь одразу придатна для інтерфейсу</h2>
        <p class="m-0 text-base leading-7 text-[var(--muted)]">
          Замість довгого markdown тексту SQLab отримує структуровані секції:
          кроки виконання, вузькі місця, оптимізації та SQL для індексів.
        </p>
      </div>

      <div class="grid gap-3">
        <article class="rounded-lg border border-[var(--border)] bg-[var(--bg)] p-[18px]">
          <span :class="`${badgeBase} bg-[var(--warning-soft)] text-[var(--warning)]`">Середній вплив</span>
          <h3 class="mt-3.5 mb-2 text-xl font-extrabold">USE TEMP B-TREE</h3>
          <p class="m-0 text-sm leading-6 text-[var(--muted)]">SQLite створює тимчасову структуру для ORDER BY, бо немає придатного індексу.</p>
        </article>
        <article class="rounded-lg border border-[var(--border)] bg-[var(--bg)] p-[18px]">
          <span :class="`${badgeBase} bg-[var(--success-soft)] text-[var(--success)]`">Рекомендація</span>
          <pre class="mt-3.5 mb-0 overflow-auto whitespace-pre-wrap rounded-lg bg-[#101820] p-3.5 font-mono text-xs leading-5 text-[#dbe7f5]">CREATE INDEX idx_employees_salary_desc
ON employees (salary DESC);</pre>
        </article>
      </div>
    </section>

    <section id="builder" class="flex items-end justify-between gap-6 border-b border-[var(--border)] bg-[color-mix(in_srgb,var(--accent-soft)_42%,var(--bg))] px-[clamp(18px,4vw,48px)] py-[clamp(48px,7vw,82px)] max-[1100px]:flex-col max-[1100px]:items-start max-[760px]:px-4 max-[760px]:py-10">
      <div class="max-w-[700px]">
        <p class="mb-2 text-xs font-extrabold uppercase tracking-[0.08em] text-[var(--accent)]">Власні завдання</p>
        <h2 class="mb-2 text-[32px] font-extrabold leading-tight">Додавай вправи зі своєю схемою і seed SQL</h2>
        <p class="m-0 text-base leading-7 text-[var(--muted)]">
          Користувач може створити задачу, описати очікуваний результат,
          додати підказки і одразу відкрити її у тренажері.
        </p>
      </div>

      <router-link :to="primaryTarget" :class="`${primaryAction} min-h-[46px] px-5 text-[15px]`">
        {{ auth.isAuthenticated() ? 'Створити завдання' : 'Почати безкоштовно' }}
      </router-link>
    </section>
  </div>
</template>
