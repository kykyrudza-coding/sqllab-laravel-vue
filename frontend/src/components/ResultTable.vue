<script setup>
defineProps({
  columns: { type: Array, default: () => [] },
  rows: { type: Array, default: () => [] },
})
</script>

<template>
  <div class="overflow-x-auto rounded-lg border border-[var(--border)] bg-[var(--surface)]">
    <table class="w-full border-collapse text-left text-[13px]">
      <thead>
        <tr>
          <th
            v-for="col in columns"
            :key="col"
            class="bg-[var(--surface-2)] px-3 py-2.5 text-[11px] font-extrabold uppercase tracking-[0.06em] text-[var(--muted)]"
          >
            {{ col }}
          </th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="(row, i) in rows" :key="i" class="hover:bg-[var(--surface-2)]">
          <td v-for="col in columns" :key="col" class="whitespace-nowrap border-t border-[var(--border)] px-3 py-3 font-mono text-[var(--text)]">
            {{ row[col] ?? 'NULL' }}
          </td>
        </tr>
        <tr v-if="!rows.length">
          <td :colspan="columns.length || 1" class="border-t border-[var(--border)] px-3 py-6 text-center text-sm text-[var(--muted)]">
            Порожній результат
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>
