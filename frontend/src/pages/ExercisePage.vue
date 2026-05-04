<script setup>
import { computed, onMounted, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useMessage } from 'naive-ui'
import ResultTable from '../components/ResultTable.vue'
import SqlEditor from '../components/SqlEditor.vue'
import { useExercisesStore } from '../stores/exercises'

const route = useRoute()
const router = useRouter()
const message = useMessage()
const store = useExercisesStore()

const query = ref('SELECT ')
const result = ref(null)
const analysis = ref(null)
const runLoading = ref(false)
const aiLoading = ref(false)
const visibleHints = ref(0)

const levelConfig = {
  basic: { label: 'Базовий', class: 'bg-[var(--success-soft)] text-[var(--success)]' },
  intermediate: { label: 'Середній', class: 'bg-[var(--warning-soft)] text-[var(--warning)]' },
  advanced: { label: 'Просунутий', class: 'bg-[var(--info-soft)] text-[var(--info)]' },
}

const description = computed(() =>
  (store.current?.description ?? '')
    .replace(/\*\*(.+?)\*\*/g, '<strong class="text-[var(--text)]">$1</strong>')
    .replace(/`(.+?)`/g, '<code class="rounded-md bg-[var(--surface-2)] px-1.5 py-0.5 font-mono text-[0.92em] text-[var(--accent-strong)]">$1</code>')
)

const resultStateClass = computed(() => {
  if (!result.value) return ''
  if (result.value.message?.includes('no expected answer')) {
    return 'border-[color-mix(in_srgb,var(--info)_35%,var(--border))] bg-[var(--info-soft)] text-[var(--info)]'
  }
  return result.value.is_correct
    ? 'border-[color-mix(in_srgb,var(--success)_35%,var(--border))] bg-[var(--success-soft)] text-[var(--success)]'
    : 'border-[color-mix(in_srgb,var(--danger)_35%,var(--border))] bg-[var(--danger-soft)] text-[var(--danger)]'
})

const structuredAnalysis = computed(() => analysis.value?.structured_analysis ?? null)
const fallbackAnalysis = computed(() =>
  (analysis.value?.ai_analysis ?? '')
    .split(/\n{2,}/)
    .map((item) => item.replace(/^#+\s*/gm, '').replace(/\*\*/g, '').trim())
    .filter(Boolean)
)

onMounted(async () => {
  store.current = null
  await store.fetchOne(route.params.id)
})

function impactLabel(impact) {
  return {
    high: 'Високий вплив',
    medium: 'Середній вплив',
    low: 'Низький вплив',
  }[impact] ?? 'Середній вплив'
}

function impactClass(impact) {
  return {
    high: 'bg-[var(--danger-soft)] text-[var(--danger)]',
    medium: 'bg-[var(--warning-soft)] text-[var(--warning)]',
    low: 'bg-[var(--success-soft)] text-[var(--success)]',
  }[impact] ?? 'bg-[var(--warning-soft)] text-[var(--warning)]'
}

function hasRunnableQuery() {
  const sql = query.value.trim()

  if (!sql || sql.toUpperCase() === 'SELECT') {
    message.warning('Завершіть SELECT-запит перед запуском.')
    return false
  }

  return true
}

async function runQuery() {
  if (!hasRunnableQuery()) return
  runLoading.value = true
  result.value = null
  try {
    result.value = await store.runQuery(route.params.id, query.value)
  } catch (e) {
    message.error(e.response?.data?.message ?? 'Помилка виконання запиту')
  } finally {
    runLoading.value = false
  }
}

async function analyzeQuery() {
  if (!hasRunnableQuery()) return
  aiLoading.value = true
  analysis.value = null
  try {
    analysis.value = await store.analyzeQuery(route.params.id, query.value)
  } catch (e) {
    message.error(e.response?.data?.message ?? 'Помилка AI-аналізу')
  } finally {
    aiLoading.value = false
  }
}
</script>

<template>
  <div v-if="!store.current" class="grid h-full place-items-center content-center gap-3 text-[var(--muted)]">
    <span class="size-7 animate-spin rounded-full border-[3px] border-[var(--surface-3)] border-t-[var(--accent)]" />
    <p class="m-0 text-sm">Завантаження завдання...</p>
  </div>

  <div v-else class="grid h-full grid-cols-[390px_minmax(0,1fr)] overflow-hidden max-[760px]:block max-[760px]:h-auto max-[760px]:min-h-full max-[760px]:overflow-y-auto">
    <aside class="min-w-0 overflow-hidden border-r border-[var(--border)] bg-[var(--surface)] max-[760px]:border-r-0 max-[760px]:border-b">
      <div class="border-b border-[var(--border)] p-[18px]">
        <button class="mb-3.5 inline-flex items-center gap-1.5 bg-transparent p-0 text-[13px] font-extrabold text-[var(--muted)] hover:text-[var(--text)]" type="button" @click="router.push('/exercises')">
          <svg class="size-4" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 19l-7-7 7-7" /></svg>
          Всі завдання
        </button>

        <div class="flex flex-wrap gap-2">
          <span :class="['inline-flex min-h-7 items-center rounded-full px-2.5 text-xs font-extrabold', levelConfig[store.current.level]?.class]">
            {{ levelConfig[store.current.level]?.label }}
          </span>
          <span class="inline-flex min-h-7 items-center rounded-full bg-[var(--surface-2)] px-2.5 text-xs font-extrabold text-[var(--muted)]">#{{ store.current.order }}</span>
          <span v-if="store.current.is_owner" class="inline-flex min-h-7 items-center rounded-full bg-[var(--info-soft)] px-2.5 text-xs font-extrabold text-[var(--info)]">Моє</span>
        </div>
      </div>

      <div class="h-[calc(100%-94px)] overflow-y-auto max-[760px]:h-auto">
        <section class="border-b border-[var(--border)] p-5">
          <h1 class="mb-3 text-2xl font-extrabold leading-tight tracking-normal">{{ store.current.title }}</h1>
          <div class="text-sm leading-7 text-[var(--muted)]" v-html="description" />
        </section>

        <section class="border-b border-[var(--border)] p-5">
          <h2 class="mb-2.5 text-xs font-extrabold uppercase tracking-[0.08em] text-[var(--muted)]">Схема таблиць</h2>
          <pre class="m-0 max-h-[280px] overflow-auto rounded-lg border border-[var(--border)] bg-[#101820] p-3.5 font-mono text-xs leading-5 text-[#dbe7f5]">{{ store.current.schema_sql?.trim() }}</pre>
        </section>

        <section class="border-b border-[var(--border)] p-5">
          <h2 class="mb-2.5 text-xs font-extrabold uppercase tracking-[0.08em] text-[var(--muted)]">Підказки</h2>

          <div v-if="visibleHints > 0" class="mb-3.5 grid gap-2.5">
            <div v-for="i in visibleHints" :key="i" class="grid grid-cols-[24px_minmax(0,1fr)] gap-2.5 rounded-lg border border-[var(--border)] bg-[var(--surface-2)] p-3">
              <span class="inline-flex size-6 items-center justify-center rounded-full bg-[var(--surface)] text-xs font-extrabold text-[var(--accent)]">{{ i }}</span>
              <p class="m-0 text-[13px] leading-5 text-[var(--muted)]">{{ store.current.hints[i - 1]?.text }}</p>
            </div>
          </div>

          <button
            v-if="visibleHints < (store.current.hints?.length ?? 0)"
            class="inline-flex min-h-[38px] w-full items-center justify-center rounded-lg border border-[var(--border)] bg-[var(--surface)] px-4 text-sm font-bold text-[var(--text)] transition hover:bg-[var(--surface-2)]"
            type="button"
            @click="visibleHints++"
          >
            {{ visibleHints === 0 ? 'Показати підказку' : 'Ще підказка' }}
          </button>
          <p v-else class="m-0 text-[13px] text-[var(--muted)]">
            {{ visibleHints > 0 ? 'Всі підказки показано' : 'Підказок немає' }}
          </p>
        </section>
      </div>
    </aside>

    <section class="grid min-w-0 grid-rows-[minmax(260px,34vh)_auto_minmax(0,1fr)] overflow-hidden max-[760px]:block max-[760px]:overflow-visible">
      <div class="grid min-h-0 grid-rows-[42px_minmax(0,1fr)] border-b border-[var(--border)] bg-[#101820] max-[760px]:h-[330px]">
        <div class="flex items-center justify-between border-b border-white/10 px-[18px] text-xs font-extrabold uppercase tracking-[0.08em] text-[#9fb0c3]">
          <span>SQL-запит</span>
          <kbd class="rounded-md border border-white/15 px-2 py-1 font-sans normal-case tracking-normal text-[#c6d3df]">Ctrl + Enter</kbd>
        </div>
        <SqlEditor v-model="query" @run="runQuery" />
      </div>

      <div class="flex flex-wrap items-center gap-2.5 border-b border-[var(--border)] bg-[var(--surface)] p-[14px_18px]">
        <button
          class="inline-flex min-h-[38px] items-center justify-center gap-2 rounded-lg border border-[var(--accent)] bg-[var(--accent)] px-4 text-sm font-bold text-white transition hover:border-[var(--accent-strong)] hover:bg-[var(--accent-strong)] disabled:cursor-not-allowed disabled:opacity-55"
          type="button"
          :disabled="runLoading"
          @click="runQuery"
        >
          <svg class="size-4" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7Z" /></svg>
          {{ runLoading ? 'Виконуємо...' : 'Виконати' }}
        </button>

        <button
          class="inline-flex min-h-[38px] items-center justify-center gap-2 rounded-lg border border-[var(--border)] bg-[var(--surface)] px-4 text-sm font-bold text-[var(--text)] transition hover:bg-[var(--surface-2)] disabled:cursor-not-allowed disabled:opacity-55"
          type="button"
          :disabled="aiLoading"
          @click="analyzeQuery"
        >
          <svg class="size-4" viewBox="0 0 24 24" aria-hidden="true"><path d="M13 3 4 14h7l-1 7 10-12h-7l1-6Z" /></svg>
          {{ aiLoading ? 'Аналізуємо...' : 'AI-аналіз' }}
        </button>
      </div>

      <div class="min-h-0 overflow-y-auto p-[18px] max-[760px]:overflow-visible">
        <div v-if="!result && !analysis" class="flex min-h-[260px] flex-col items-center justify-center rounded-lg border border-dashed border-[var(--border)] p-6 text-center">
          <span class="mb-3.5 inline-flex size-11 items-center justify-center rounded-lg bg-[var(--surface-2)] text-[var(--muted)]">
            <svg class="size-[22px]" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 10h18M3 14h18M10 3v18" /></svg>
          </span>
          <h2 class="mb-2 text-lg font-extrabold">Результат з'явиться тут</h2>
          <p class="m-0 max-w-[360px] text-sm leading-6 text-[var(--muted)]">Напиши SQL-запит і запусти його.</p>
        </div>

        <div v-else class="grid gap-4">
          <section v-if="result">
            <div :class="['mb-3.5 flex items-center justify-between gap-3 rounded-lg border p-3.5 text-sm font-bold', resultStateClass]">
              <span>{{ result.message }}</span>
              <strong v-if="result.rows">{{ result.rows.length }} рядків</strong>
            </div>
            <ResultTable :columns="result.columns" :rows="result.rows" />
          </section>

          <section v-if="analysis" class="rounded-lg border border-[var(--border)] bg-[var(--surface)] p-4">
            <div class="mb-3.5 flex items-start justify-between gap-4">
              <div>
                <p class="mb-1 text-xs font-extrabold uppercase tracking-[0.08em] text-[var(--accent)]">AI-аналіз</p>
                <h2 class="m-0 text-[22px] font-extrabold leading-tight">Продуктивність запиту</h2>
              </div>
              <span class="inline-flex min-h-7 items-center rounded-full bg-[var(--info-soft)] px-2.5 text-xs font-extrabold text-[var(--info)]">Laravel AI SDK</span>
            </div>

            <template v-if="structuredAnalysis">
              <p class="mb-4 text-sm leading-7 text-[var(--muted)]">{{ structuredAnalysis.summary }}</p>

              <div v-if="structuredAnalysis.execution_steps?.length" class="border-t border-[var(--border)] pt-4">
                <h3 class="mb-3 text-base font-extrabold">Як виконується запит</h3>
                <ol class="grid list-decimal gap-2 pl-5 text-sm leading-6 text-[var(--muted)]">
                  <li v-for="step in structuredAnalysis.execution_steps" :key="step">{{ step }}</li>
                </ol>
              </div>

              <div v-if="structuredAnalysis.bottlenecks?.length" class="mt-4 border-t border-[var(--border)] pt-4">
                <h3 class="mb-3 text-base font-extrabold">Вузькі місця</h3>
                <div class="grid gap-2.5">
                  <article v-for="item in structuredAnalysis.bottlenecks" :key="`${item.title}-${item.detail}`" class="rounded-lg border border-[var(--border)] bg-[var(--surface-2)] p-3.5">
                    <div class="mb-2 flex items-center justify-between gap-3">
                      <strong class="text-sm">{{ item.title }}</strong>
                      <span :class="['inline-flex min-h-7 items-center rounded-full px-2.5 text-xs font-extrabold', impactClass(item.impact)]">{{ impactLabel(item.impact) }}</span>
                    </div>
                    <p class="m-0 text-[13px] leading-5 text-[var(--muted)]">{{ item.detail }}</p>
                  </article>
                </div>
              </div>

              <div v-if="structuredAnalysis.optimizations?.length" class="mt-4 border-t border-[var(--border)] pt-4">
                <h3 class="mb-3 text-base font-extrabold">Що покращити</h3>
                <ul class="grid list-disc gap-2 pl-5 text-sm leading-6 text-[var(--muted)]">
                  <li v-for="item in structuredAnalysis.optimizations" :key="item">{{ item }}</li>
                </ul>
              </div>

              <div v-if="structuredAnalysis.index_recommendations?.length" class="mt-4 border-t border-[var(--border)] pt-4">
                <h3 class="mb-3 text-base font-extrabold">Індекси</h3>
                <div class="grid gap-2.5">
                  <article
                    v-for="item in structuredAnalysis.index_recommendations"
                    :key="`${item.statement}-${item.reason}`"
                    class="rounded-lg border border-[var(--border)] bg-[var(--surface-2)] p-3.5"
                  >
                    <pre v-if="item.statement" class="mb-2.5 overflow-auto whitespace-pre-wrap rounded-lg border border-[var(--border)] bg-[#101820] p-3.5 font-mono text-xs leading-5 text-[#dbe7f5]">{{ item.statement }}</pre>
                    <p class="m-0 text-[13px] leading-5 text-[var(--muted)]">{{ item.reason }}</p>
                    <small class="mt-2 block text-[13px] leading-5 text-[var(--muted)]">{{ item.expected_effect }}</small>
                  </article>
                </div>
              </div>

              <div v-if="structuredAnalysis.rewritten_query" class="mt-4 border-t border-[var(--border)] pt-4">
                <h3 class="mb-3 text-base font-extrabold">Варіант переписування</h3>
                <pre class="m-0 overflow-auto whitespace-pre-wrap rounded-lg border border-[var(--border)] bg-[#101820] p-3.5 font-mono text-xs leading-5 text-[#dbe7f5]">{{ structuredAnalysis.rewritten_query }}</pre>
              </div>
            </template>

            <div v-else class="border-t border-[var(--border)] pt-4">
              <h3 class="mb-3 text-base font-extrabold">Відповідь</h3>
              <p v-for="paragraph in fallbackAnalysis" :key="paragraph" class="mb-4 text-sm leading-7 text-[var(--muted)]">
                {{ paragraph }}
              </p>
            </div>
          </section>
        </div>
      </div>
    </section>
  </div>
</template>
