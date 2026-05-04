<script setup>
import { computed } from 'vue'
import { useRouter } from 'vue-router'

const props = defineProps({
  exercise: { type: Object, required: true },
  progress: { type: Object, default: null },
  compact: { type: Boolean, default: false },
  showDescription: { type: Boolean, default: true },
  levelLabel: { type: String, default: '' },
})

const router = useRouter()

const levelBarClass = {
  basic: 'before:bg-[var(--success)]',
  intermediate: 'before:bg-[var(--warning)]',
  advanced: 'before:bg-[var(--info)]',
}

const plainDescription = computed(() =>
  props.exercise.description?.replace(/\*\*(.+?)\*\*/g, '$1').replace(/`(.+?)`/g, '$1') ?? ''
)

const status = computed(() => {
  if (props.progress?.status === 'completed') {
    return { label: 'Виконано', class: 'bg-[var(--success-soft)] text-[var(--success)]' }
  }
  if (props.progress) {
    return { label: 'У роботі', class: 'bg-[var(--warning-soft)] text-[var(--warning)]' }
  }
  return { label: 'Не почато', class: 'bg-[var(--surface-2)] text-[var(--muted)]' }
})

const authorLabel = computed(() => {
  if (props.exercise.is_owner) return 'Моє завдання'
  return props.exercise.author?.name ? `Автор: ${props.exercise.author.name}` : 'Системне'
})

function openExercise() {
  router.push(`/exercises/${props.exercise.id}`)
}
</script>

<template>
  <article
    :class="[
      'group relative flex min-h-[156px] cursor-pointer items-stretch justify-between gap-4 overflow-hidden rounded-xl border border-[var(--border)] bg-[var(--surface)]/60 backdrop-blur-md p-[20px] transition-all duration-300 before:absolute before:inset-y-0 before:left-0 before:w-1 hover:-translate-y-1 hover:border-[var(--accent)] hover:shadow-2xl hover:shadow-[var(--accent)]/10 max-[760px]:min-h-0 max-[760px]:flex-col',
      compact ? 'min-h-[104px]' : '',
      levelBarClass[exercise.level],
    ]"
    role="button"
    tabindex="0"
    @click="openExercise"
    @keydown.enter="openExercise"
  >
    <div class="min-w-0 pl-1">
      <div class="mb-3 flex flex-wrap gap-2 text-xs font-bold text-[var(--muted)]">
        <span class="font-mono text-[var(--accent)]">#{{ String(exercise.order).padStart(2, '0') }}</span>
        <span>{{ levelLabel }}</span>
        <span>{{ authorLabel }}</span>
      </div>

      <h2 class="mb-2 text-lg font-bold leading-tight tracking-normal text-[var(--text)] transition group-hover:text-[var(--accent-strong)]">
        {{ exercise.title }}
      </h2>
      <p v-if="showDescription && !compact" class="line-clamp-2 max-w-[60ch] text-sm leading-6 text-[var(--muted)]">
        {{ plainDescription }}
      </p>
    </div>

    <div class="flex flex-col items-end justify-between gap-3 max-[760px]:flex-row max-[760px]:items-center">
      <span :class="['inline-flex min-h-7 items-center rounded-full px-2.5 text-xs font-extrabold whitespace-nowrap', status.class]">
        {{ status.label }}
      </span>
      <svg class="size-5 text-[var(--muted-2)] transition group-hover:text-[var(--accent)]" viewBox="0 0 24 24" aria-hidden="true">
        <path d="M9 5l7 7-7 7" />
      </svg>
    </div>
  </article>
</template>
