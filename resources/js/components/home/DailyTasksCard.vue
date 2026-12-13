<script setup>
// Today's task note. The tasks are saved on the server and last for the day in India; when the
// day changes, also with the page open, the old ones expire and a message says so.
import { computed, ref, watch } from 'vue'

import BaseIcon from '@/components/ui/BaseIcon.vue'
import { useToast } from '@/composables/useToast'
import { useDailyTasksStore } from '@/stores/dailyTasks'
import { formatDate } from '@/utils/dates'
import { plural } from '@/utils/format'

const MAX = 200

// The server clock's day, YYYY-MM-DD.
const props = defineProps({ today: { type: String, required: true } })

const store = useDailyTasksStore()
const toast = useToast()
const text = ref('')
const adding = ref(false)

watch(() => props.today, () => store.load(), { immediate: true })

const done = computed(() => store.items.filter((task) => task.done).length)
const expiredText = computed(() => {
  if (!store.expired) return ''
  const { done: finished, notDone } = store.expired
  const parts = [finished && `${finished} done`, notDone && `${notDone} not finished`]
  return `Earlier ${plural(finished + notDone, 'task')} expired: ${parts.filter(Boolean).join(', ')}.`
})

const report = (result) => result.ok || toast.error(result.error)

async function add() {
  const value = text.value.trim()
  if (!value || adding.value) return
  adding.value = true
  const result = await store.add(value)
  adding.value = false
  if (result.ok) text.value = ''
  report(result)
}
</script>

<template>
  <div class="card flex flex-col">
    <div class="card-head">
      <div>
        <p class="t-micro text-link">Daily note</p>
        <h2 class="t-h2">{{ formatDate(today, { weekday: 'short', day: 'numeric', month: 'short' }) }}</h2>
      </div>
      <p class="t-h3 text-accent-ink">{{ done }} / {{ store.items.length }} done</p>
    </div>

    <div
      v-if="expiredText"
      class="flex items-start gap-2 border-b-2 border-line bg-raised px-4 py-2"
      role="status"
    >
      <BaseIcon name="info" :size="16" class="mt-0.5 text-accent-ink" />
      <p class="min-w-0 flex-1 text-[13px]">{{ expiredText }}</p>
      <button
        type="button"
        class="shrink-0 text-muted hover:text-ink"
        aria-label="Close message"
        @click="store.dismissExpired()"
      >
        <BaseIcon name="close" :size="16" />
      </button>
    </div>

    <div class="relative min-h-[12rem] flex-1">
      <div
        v-if="!store.items.length"
        class="t-micro absolute inset-0 flex flex-col items-center justify-center gap-2 text-subtle"
      >
        <template v-if="store.status === 'error'">
          <p>Tasks could not be loaded</p>
          <button type="button" class="text-link underline" @click="store.load()">Try again</button>
        </template>
        <p v-else-if="store.status !== 'ready'" role="status">Loading…</p>
        <p v-else>Nothing planned today</p>
      </div>
      <ul v-else class="scroll-area absolute inset-0" tabindex="0" role="region" aria-label="Today's tasks">
        <li
          v-for="task in store.items"
          :key="task.id"
          class="flex items-center gap-3 border-b-2 border-line px-4 py-3 last:border-b-0"
        >
          <input
            type="checkbox"
            class="size-4 shrink-0 accent-[var(--primary)]"
            :checked="task.done"
            :aria-label="task.text"
            @change="store.setDone(task, $event.target.checked).then(report)"
          />
          <span class="min-w-0 flex-1 text-[13px] break-words" :class="task.done && 'text-muted line-through'">{{
            task.text
          }}</span>
          <button
            type="button"
            class="shrink-0 text-muted hover:text-danger"
            :aria-label="`Remove ${task.text}`"
            @click="store.remove(task.id).then(report)"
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
        :maxlength="MAX"
      />
      <button
        type="submit"
        class="t-micro shrink-0 border-2 border-line bg-surface px-2 hover:border-primary disabled:opacity-55"
        :disabled="adding"
      >
        Add
      </button>
    </form>
  </div>
</template>
