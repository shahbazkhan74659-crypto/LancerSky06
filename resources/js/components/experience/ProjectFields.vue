<script setup>
// The cards only a Projects entry has (03 to 06). `form` is the parent's reactive object and the
// inputs write straight into it.
import BaseField from '@/components/ui/BaseField.vue'
import RepeatList from '@/components/ui/RepeatList.vue'
import SectionHead from '@/components/ui/SectionHead.vue'
import TagInput from '@/components/ui/TagInput.vue'

import ImageAttach from './ImageAttach.vue'
import { PROJECT_LIMITS, newFeature } from './projectsForm'

defineProps({
  form: { type: Object, required: true },
  // Messages by "list.rowId.field", shown after Save is pressed.
  errors: { type: Object, default: () => ({}) },
})

const STACK = [
  { key: 'frontend', label: 'Frontend', placeholder: 'e.g. Vue.js, Tailwind CSS...' },
  { key: 'backend', label: 'Backend', placeholder: 'e.g. Laravel, PHP...' },
  { key: 'database', label: 'Database', placeholder: 'e.g. PostgreSQL...' },
]
</script>

<template>
  <section class="card">
    <SectionHead
      index="03"
      title="Problem statement"
      subtitle="What problem does this project solve, and for whom?"
    />
    <div class="p-5">
      <BaseField
        v-model="form.problem"
        label="Problem statement"
        hide-label
        as="textarea"
        rows="4"
        counter
        :maxlength="PROJECT_LIMITS.problem"
        placeholder="Describe the core problem this project solves..."
      />
    </div>
  </section>

  <section class="card">
    <SectionHead
      index="04"
      title="Screenshot"
      subtitle="Optional. One wide picture of the project in use."
    />
    <div class="p-5">
      <ImageAttach v-model="form.screenshot" label="Drop or select a screenshot" />
    </div>
  </section>

  <section class="card">
    <SectionHead
      index="05"
      title="Tech stack"
      subtitle="The technologies used, grouped by where they run."
    />
    <div class="flex flex-col gap-5 p-5">
      <TagInput
        v-for="group in STACK"
        :key="group.key"
        v-model="form[group.key]"
        :label="group.label"
        noun="tags"
        :placeholder="group.placeholder"
      />
    </div>
  </section>

  <section class="card">
    <SectionHead
      index="06"
      title="Key features"
      subtitle="Optional. The main things your project can do."
    >
      <span class="t-micro text-muted"
        >{{ form.features.length }} / {{ PROJECT_LIMITS.features }} max</span
      >
    </SectionHead>
    <div class="p-5">
      <RepeatList
        v-model="form.features"
        :create="newFeature"
        :max="PROJECT_LIMITS.features"
        noun="feature"
      >
        <template #default="{ item }">
          <div class="grid gap-4 md:grid-cols-[18rem_minmax(0,1fr)]">
            <BaseField
              v-model="item.title"
              :error="errors[`features.${item.id}.title`]"
              label="Feature title"
              maxlength="60"
              placeholder="e.g. Instant town and GIDC index"
            />
            <BaseField
              v-model="item.note"
              label="Short description"
              maxlength="160"
              placeholder="How it works..."
            />
          </div>
        </template>
      </RepeatList>
    </div>
  </section>
</template>
