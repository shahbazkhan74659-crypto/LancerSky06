<script setup>
// A stored picture, shown whole in a fixed frame. It opens at full size in a new tab.
defineProps({
  image: { type: Object, required: true },
  title: { type: String, required: true },
})
</script>

<template>
  <a
    :href="image.url"
    target="_blank"
    rel="noopener"
    class="flex aspect-video min-w-0 flex-1 items-center justify-center border-2 border-line bg-raised"
  >
    <img :src="image.url" :alt="title" class="size-full object-contain" />
  </a>
</template>
