<script setup>
import { computed, useAttrs, useId } from 'vue'

import BaseIcon from './BaseIcon.vue'

defineOptions({ inheritAttrs: false })

const model = defineModel({ type: [String, Number], default: '' })
const props = defineProps({
  label: { type: String, required: true },
  as: { type: String, default: 'input' },
  type: { type: String, default: 'text' },
  options: { type: Array, default: () => [] },
  icon: { type: String, default: '' },
  prefix: { type: String, default: '' },
  error: { type: String, default: '' },
  hint: { type: String, default: '' },
  note: { type: String, default: '' },
  required: Boolean,
  maxlength: { type: [Number, String], default: null },
  counter: Boolean,
  hideLabel: Boolean,
})

const attrs = useAttrs()
const controlAttrs = computed(() =>
  Object.fromEntries(Object.entries(attrs).filter(([key]) => key !== 'class')),
)
const id = useId()
const describedBy = computed(
  () =>
    [props.error && `${id}-error`, props.hint && `${id}-hint`].filter(Boolean).join(' ') ||
    undefined,
)
const items = computed(() =>
  props.options.map((option) =>
    typeof option === 'object' ? option : { value: option, label: option },
  ),
)
</script>

<template>
  <div class="flex min-w-0 flex-col gap-1.5" :class="$attrs.class">
    <div class="flex items-end justify-between gap-3" :class="hideLabel && !counter && 'sr-only'">
      <label :for="id" class="t-label" :class="hideLabel && 'sr-only'">
        {{ label }}
        <span v-if="required" class="text-danger" aria-hidden="true">*</span>
      </label>
      <span class="flex items-center gap-2">
        <slot name="aside" />
        <span v-if="note" class="t-micro text-subtle">{{ note }}</span>
        <span v-if="counter && maxlength" class="t-micro text-subtle">
          {{ String(model ?? '').length }} / {{ maxlength }}
        </span>
      </span>
    </div>

    <div class="flex min-w-0">
      <span
        v-if="prefix"
        class="t-data flex items-center border-2 border-r-0 border-line bg-raised px-3"
        aria-hidden="true"
        >{{ prefix }}</span
      >
      <div class="relative min-w-0 flex-1">
        <BaseIcon
          v-if="icon"
          :name="icon"
          class="pointer-events-none absolute top-3 left-3 text-subtle"
        />
        <select
          v-if="as === 'select'"
          :id="id"
          v-model="model"
          v-bind="controlAttrs"
          class="control appearance-none pr-10!"
          :class="icon && 'pl-10!'"
          :required="required"
          :aria-invalid="!!error"
          :aria-describedby="describedBy"
        >
          <option v-for="option in items" :key="option.value" :value="option.value">
            {{ option.label }}
          </option>
        </select>
        <textarea
          v-else-if="as === 'textarea'"
          :id="id"
          v-model="model"
          v-bind="controlAttrs"
          class="control block"
          :maxlength="maxlength ?? undefined"
          :aria-required="required || undefined"
          :aria-invalid="!!error"
          :aria-describedby="describedBy"
        />
        <input
          v-else
          :id="id"
          v-model="model"
          v-bind="controlAttrs"
          class="control"
          :class="[icon && 'pl-10!', $slots.trailing && 'pr-16!']"
          :type="type"
          :maxlength="maxlength ?? undefined"
          :aria-required="required || undefined"
          :aria-invalid="!!error"
          :aria-describedby="describedBy"
        />
        <BaseIcon
          v-if="as === 'select'"
          name="unfold_more"
          class="pointer-events-none absolute top-3 right-3 text-subtle"
        />
        <div v-if="$slots.trailing" class="absolute inset-y-0 right-1 flex items-center">
          <slot name="trailing" />
        </div>
      </div>
      <slot name="append" />
    </div>

    <p v-if="error" :id="`${id}-error`" class="t-micro flex items-center gap-1 text-danger">
      <BaseIcon name="error" :size="14" /> {{ error }}
    </p>
    <p v-if="hint" :id="`${id}-hint`" class="text-xs text-subtle">{{ hint }}</p>
  </div>
</template>
