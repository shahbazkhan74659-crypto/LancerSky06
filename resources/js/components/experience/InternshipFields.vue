<script setup>
// The cards only an Internship entry has (02 to 04). `form` is the parent's reactive object and
// the inputs write straight into it. The picked certificate stays in the page: only its name and
// size are shown, and nothing is uploaded yet.
import BaseButton from '@/components/ui/BaseButton.vue'
import BaseField from '@/components/ui/BaseField.vue'
import BaseIcon from '@/components/ui/BaseIcon.vue'
import FileDrop from '@/components/ui/FileDrop.vue'
import RepeatList from '@/components/ui/RepeatList.vue'
import SectionHead from '@/components/ui/SectionHead.vue'
import TagInput from '@/components/ui/TagInput.vue'
import { IMAGE_TYPES } from '@/utils/files'
import { formatBytes } from '@/utils/format'

import { INTERNSHIP_LIMITS, newBuiltProject, newWorkItem } from './internshipForm'

defineProps({ form: { type: Object, required: true } })
</script>

<template>
  <section class="card">
    <SectionHead
      index="02"
      title="What I worked on"
      subtitle="The tasks you did or helped with, one per row."
    >
      <span class="t-micro text-muted"
        >{{ form.work.length }} / {{ INTERNSHIP_LIMITS.work }} rows</span
      >
    </SectionHead>
    <div class="p-5">
      <RepeatList
        v-model="form.work"
        :create="newWorkItem"
        :max="INTERNSHIP_LIMITS.work"
        noun="work item"
      >
        <template #default="{ item, index }">
          <BaseField
            v-model="item.text"
            :label="`Work item ${index + 1}`"
            hide-label
            maxlength="160"
            placeholder="Describe a task, research activity or build you contributed to..."
          />
        </template>
      </RepeatList>
    </div>
  </section>

  <section class="card">
    <SectionHead
      index="03"
      title="Certificate"
      subtitle="Optional. A photo or scan of your completion certificate. Images only, no PDF."
    />
    <div class="flex flex-col gap-3 p-5">
      <FileDrop
        label="Drop or select a certificate image"
        hint="JPG or PNG up to 2 MB"
        :types="IMAGE_TYPES"
        @select="form.certificate = $event"
      />
      <div v-if="form.certificate" class="card flex flex-wrap items-center gap-3 p-3">
        <span class="bg-plinth p-2 text-plinth-ink"><BaseIcon name="description" /></span>
        <p class="min-w-0 flex-1">
          <span class="t-label block break-all normal-case">{{ form.certificate.name }}</span
          ><span class="t-micro text-muted">{{ formatBytes(form.certificate.size) }}</span>
        </p>
        <BaseButton variant="danger" size="sm" @click="form.certificate = null">Remove</BaseButton>
      </div>
      <p class="flex gap-2 border-l-4 border-primary bg-well p-3 text-[13px] text-muted">
        <BaseIcon name="lock" :size="16" /> Private. Only you will see it. Nothing is saved yet.
      </p>
    </div>
  </section>

  <section class="card">
    <SectionHead
      index="04"
      title="Projects built here"
      subtitle="Optional. What you built during the internship, with the tech stack and tools you used."
    >
      <span class="t-micro text-muted"
        >{{ form.projects.length }} / {{ INTERNSHIP_LIMITS.projects }} projects</span
      >
    </SectionHead>
    <div class="p-5">
      <RepeatList
        v-model="form.projects"
        :create="newBuiltProject"
        :max="INTERNSHIP_LIMITS.projects"
        noun="project"
      >
        <template #default="{ item }">
          <div class="grid gap-4 md:grid-cols-[minmax(0,1fr)_14rem]">
            <BaseField
              v-model="item.name"
              label="Project name"
              maxlength="80"
              placeholder="e.g. Vapi Trade Directory"
            />
            <BaseField
              v-model="item.category"
              label="Category"
              maxlength="40"
              placeholder="e.g. Directory UI"
            />
            <BaseField
              v-model="item.description"
              class="md:col-span-2"
              label="Description"
              maxlength="160"
              placeholder="Short summary of what this project did..."
            />
            <TagInput
              v-model="item.tools"
              class="md:col-span-2"
              label="Tech stack &amp; tool tags"
              noun="tags"
              placeholder="Add a technology or tool (e.g. Vue.js, Figma)..."
            />
            <BaseField
              v-model="item.url"
              class="md:col-span-2"
              label="GitHub repo or live site (URL)"
              type="url"
              icon="link"
              placeholder="https://github.com/you/project or https://example.in"
            />
          </div>
        </template>
      </RepeatList>
    </div>
  </section>
</template>
