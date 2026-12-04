<script setup>
// The client's request, as quoted text.
import DetailCard from './DetailCard.vue'

defineProps({ text: { type: String, required: true } })
</script>

<template>
  <DetailCard title="Client brief" meta="Requirement">
    <blockquote class="border-l-4 border-accent pl-4 text-base break-words whitespace-pre-line">
      “{{ text }}”
    </blockquote>
  </DetailCard>
</template>
