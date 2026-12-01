<script setup>
import { ref } from 'vue';

const count = ref(0);
</script>

<template>
    <main class="flex min-h-screen flex-col items-center justify-center gap-6 bg-slate-50 px-4 text-slate-900">
        <h1 class="text-3xl font-semibold">LancerSky</h1>
        <p class="text-slate-600">Laravel, Vite and Vue are working.</p>
        <button
            type="button"
            class="rounded-lg bg-slate-900 px-5 py-2 font-medium text-white hover:bg-slate-700"
            @click="count++"
        >
            Clicked {{ count }} times
        </button>
    </main>
</template>
