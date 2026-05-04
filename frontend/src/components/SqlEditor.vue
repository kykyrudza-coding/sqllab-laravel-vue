<script setup>
import { onMounted, onBeforeUnmount, ref, watch } from 'vue'
import { EditorState } from '@codemirror/state'
import { EditorView, keymap, lineNumbers, highlightActiveLine } from '@codemirror/view'
import { defaultKeymap, history, historyKeymap } from '@codemirror/commands'
import { sql } from '@codemirror/lang-sql'
import { oneDarkHighlightStyle } from '@codemirror/theme-one-dark'
import { syntaxHighlighting } from '@codemirror/language'

const props = defineProps({
  modelValue: { type: String, default: '' },
})
const emit = defineEmits(['update:modelValue', 'run'])

const container = ref(null)
let view = null

const baseTheme = EditorView.theme({
  '&': {
    height: '100%',
    backgroundColor: '#101820',
    fontSize: '13px',
  },
  '&.cm-focused': { outline: 'none' },
  '.cm-content': { padding: '12px 4px', caretColor: '#2dd4bf' },
  '.cm-cursor': { borderLeftColor: '#2dd4bf', borderLeftWidth: '2px' },
  '.cm-scroller': {
    fontFamily: "'JetBrains Mono', 'Fira Code', 'Cascadia Code', Consolas, monospace",
    lineHeight: '1.7',
    overflow: 'auto',
  },
  '.cm-gutters': {
    backgroundColor: '#101820',
    borderRight: '1px solid rgba(255,255,255,0.1)',
    color: '#607083',
    paddingRight: '4px',
  },
  '.cm-gutter': { minWidth: '40px' },
  '.cm-lineNumbers .cm-gutterElement': { paddingLeft: '8px' },
  '.cm-activeLine': { backgroundColor: 'rgba(255,255,255,0.04)' },
  '.cm-activeLineGutter': { backgroundColor: 'rgba(255,255,255,0.04)', color: '#c6d3df' },
  '.cm-selectionBackground, ::selection': { backgroundColor: '#0f766e !important' },
}, { dark: true })

const runKeymap = keymap.of([{
  key: 'Ctrl-Enter',
  run() { emit('run'); return true },
}])

onMounted(() => {
  view = new EditorView({
    state: EditorState.create({
      doc: props.modelValue,
      extensions: [
        baseTheme,
        syntaxHighlighting(oneDarkHighlightStyle),
        lineNumbers(),
        highlightActiveLine(),
        history(),
        keymap.of([...defaultKeymap, ...historyKeymap]),
        runKeymap,
        sql(),
        EditorView.updateListener.of((update) => {
          if (update.docChanged) emit('update:modelValue', update.state.doc.toString())
        }),
      ],
    }),
    parent: container.value,
  })
})

watch(() => props.modelValue, (val) => {
  if (!view || view.state.doc.toString() === val) return
  view.dispatch({ changes: { from: 0, to: view.state.doc.length, insert: val } })
})

onBeforeUnmount(() => view?.destroy())
</script>

<template>
  <div ref="container" class="h-full w-full" />
</template>
