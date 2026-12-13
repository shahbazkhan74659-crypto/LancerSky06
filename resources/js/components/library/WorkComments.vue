<script setup>
// The comments of a work. For now the section is only shown: comments have no table, so there
// are none and posting is switched off.
import { ref } from 'vue'

import UserAvatar from '@/components/shell/UserAvatar.vue'
import BaseButton from '@/components/ui/BaseButton.vue'
import SectionHead from '@/components/ui/SectionHead.vue'

const MAX = 500

const text = ref('')
</script>

<template>
  <section class="card" aria-labelledby="comments">
    <SectionHead id="comments" title="Comments (0)" />

    <div class="flex items-start gap-4 border-b-2 border-line p-6">
      <UserAvatar :size="36" />
      <div class="flex min-w-0 flex-1 flex-col gap-2">
        <textarea
          v-model="text"
          class="control block"
          rows="3"
          :maxlength="MAX"
          placeholder="Write a comment…"
          aria-label="Write a comment"
        />
        <div class="flex items-center justify-between gap-3">
          <span class="t-micro text-subtle">{{ text.length }} / {{ MAX }}</span>
          <BaseButton variant="primary" size="sm" disabled>Post comment</BaseButton>
        </div>
      </div>
    </div>

    <p class="p-6 text-muted">No comments yet.</p>
  </section>
</template>
