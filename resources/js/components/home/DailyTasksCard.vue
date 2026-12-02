<script setup>
// Today's task note. Sample tasks; changes live only on this page until the
// backend can save a note per day.
import { computed, ref } from 'vue'

import BaseIcon from '@/components/ui/BaseIcon.vue'
import { formatDate } from '@/utils/dates'

const props = defineProps({
  today: { type: String, required: true },
  initial: { type: Array, default: () => [] },
})

const tasks = ref(props.initial.map((task) => ({ ...task })))
const text = ref('')
let nextId = props.initial.length + 1

const done = computed(() => tasks.value.filter((task) => task.done).length)

function add() {
  const value = text.value.trim()
  if (!value) return
  tasks.value.push({ id: `new-${nextId++}`, text: value, done: false })
  text.value = ''
}

function remove(id) {
  tasks.value = tasks.value.filter((task) => task.id !== id)
}
</script>

<template>
  <div class="card flex flex-col">
    <div class="card-head">
      <div>
        <p class="t-micro text-link">Daily note</p>
        <h2 class="t-h2">{{ formatDate(today, { weekday: 'short', day: 'numeric', month: 'short' }) }}</h2>
      </div>
      <p class="t-h3 text-accent-ink">{{ done }} / {{ tasks.length }} done</p>
    </div>

    <div class="relative min-h-[12rem] flex-1">
      <p v-if="!tasks.length" class="t-micro absolute inset-0 flex items-center justify-center text-subtle">
        Nothing planned today
      </p>
      <ul v-else class="scroll-area absolute inset-0" tabindex="0" role="region" aria-label="Today's tasks">
        <li
          v-for="task in tasks"
          :key="task.id"
          class="flex items-center gap-3 border-b-2 border-line px-4 py-3 last:border-b-0"
        >
          <input v-model="task.done" type="checkbox" class="size-4 shrink-0 accent-[var(--primary)]" :aria-label="task.text" />
          <span class="min-w-0 flex-1 text-[13px] break-words" :class="task.done && 'text-muted line-through'">{{
            task.text
          }}</span>
          <button
            type="button"
            class="shrink-0 text-muted hover:text-danger"
            :aria-label="`Remove ${task.text}`"
            @click="remove(task.id)"
          >
            <BaseIcon name="close" :size="16" />
          </button>
        </li>
      </ul>
    </div>

    <form class="flex gap-1.5 border-t-2 border-line bg-raised p-1.5" @submit.prevent="add">
      <input
        v-model="text"
        class="control min-h-8! min-w-0 flex-1 px-2! py-1! text-[13px]!"
        placeholder="Add a task"
        aria-label="New task"
      />
      <button
        type="submit"
        class="t-micro shrink-0 border-2 border-line bg-surface px-2 hover:border-primary"
      >
        Add
      </button>
    </form>
  </div>
</template>
