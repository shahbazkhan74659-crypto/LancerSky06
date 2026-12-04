<script setup>
// The cards only a Job entry has (03 to 06). `form` is the parent's reactive object and the
// inputs write straight into it.
import BaseField from '@/components/ui/BaseField.vue'
import RepeatList from '@/components/ui/RepeatList.vue'
import SectionHead from '@/components/ui/SectionHead.vue'
import TagInput from '@/components/ui/TagInput.vue'
import { JOB_LIMITS, newAchievement, newMilestone, newResponsibility } from './jobForm'

defineProps({
  form: { type: Object, required: true },
  // Messages by "list.rowId.field", shown after Save is pressed.
  errors: { type: Object, default: () => ({}) },
})
</script>

<template>
  <section class="card">
    <SectionHead index="03" title="Role &amp; responsibilities" subtitle="Which roles did you hold, and what did you look after in each one?">
      <span class="t-micro text-muted"
        >{{ form.responsibilities.length }} / {{ JOB_LIMITS.responsibilities }} rows</span
      >
    </SectionHead>
    <div class="p-5">
      <RepeatList
        v-model="form.responsibilities"
        :create="newResponsibility"
        :max="JOB_LIMITS.responsibilities"
        noun="responsibility"
      >
        <template #default="{ item }">
          <div class="grid gap-4 md:grid-cols-[14rem_minmax(0,1fr)]">
            <BaseField
              v-model="item.role"
              label="Role name"
              maxlength="40"
              placeholder="e.g. Team Lead"
            />
            <BaseField
              v-model="item.text"
              :error="errors[`responsibilities.${item.id}.text`]"
              label="Responsibility"
              maxlength="160"
              placeholder="Describe a core responsibility or system you owned..."
            />
          </div>
        </template>
      </RepeatList>
    </div>
  </section>

  <section class="card">
    <SectionHead index="04" title="Speciality &amp; skills" subtitle="The tools you used and the kind of work you did most.">
      <span class="t-micro text-muted">Tags &amp; focus</span>
    </SectionHead>
    <div class="flex flex-col gap-5 p-5">
      <TagInput
        v-model="form.skills"
        label="Technical skills"
        noun="skills"
        :max="JOB_LIMITS.skills"
        placeholder="Type a skill (e.g. Vue.js 3) and click Add..."
      />
      <BaseField
        v-model="form.focus"
        label="Primary focus"
        as="textarea"
        rows="3"
        counter
        :maxlength="JOB_LIMITS.focus"
        placeholder="Summarize the main domain or interface work you focused on..."
      />
    </div>
  </section>

  <section class="card">
    <SectionHead
      index="05"
      title="Your best results"
      subtitle="Optional. What got better because of your work? For example: billing became 42% faster."
    >
      <span class="t-micro text-muted"
        >{{ form.achievements.length }} / {{ JOB_LIMITS.achievements }} max</span
      >
    </SectionHead>
    <div class="p-5">
      <RepeatList
        v-model="form.achievements"
        :create="newAchievement"
        :max="JOB_LIMITS.achievements"
        noun="result"
      >
        <template #default="{ item }">
          <div class="grid gap-4 md:grid-cols-[minmax(0,1fr)_14rem]">
            <BaseField
              v-model="item.label"
              :error="errors[`achievements.${item.id}.label`]"
              label="What got better?"
              maxlength="40"
              placeholder="e.g. Billing speed"
            />
            <BaseField
              v-model="item.value"
              :error="errors[`achievements.${item.id}.value`]"
              label="By how much?"
              maxlength="12"
              placeholder="e.g. 42%"
            />
            <BaseField
              v-model="item.note"
              class="md:col-span-2"
              label="How did you do it?"
              maxlength="120"
              placeholder="e.g. Rebuilt the billing screen so invoices need fewer steps"
            />
          </div>
        </template>
      </RepeatList>
    </div>
  </section>

  <section class="card">
    <SectionHead index="06" title="Career timeline" subtitle="Optional. Important moments in order, such as joining or a promotion.">
      <span class="t-micro text-muted"
        >{{ form.milestones.length }} / {{ JOB_LIMITS.milestones }} milestones</span
      >
    </SectionHead>
    <div class="p-5">
      <RepeatList
        v-model="form.milestones"
        :create="newMilestone"
        :max="JOB_LIMITS.milestones"
        noun="milestone"
      >
        <template #default="{ item }">
          <div class="grid gap-4 md:grid-cols-2">
            <BaseField
              v-model="item.title"
              :error="errors[`milestones.${item.id}.title`]"
              label="Milestone title"
              maxlength="80"
              placeholder="e.g. Joined as Junior Frontend Developer"
            />
            <BaseField v-model="item.date" label="Date" type="date" />
            <BaseField
              v-model="item.note"
              class="md:col-span-2"
              label="Note"
              maxlength="160"
              placeholder="What happened at this step?"
            />
          </div>
        </template>
      </RepeatList>
    </div>
  </section>
</template>
