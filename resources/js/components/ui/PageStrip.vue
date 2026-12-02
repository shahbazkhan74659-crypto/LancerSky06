<!-- Thin context bar that sits above a screen: breadcrumb on the left, status on the right. -->
<template>
  <div
    class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2 border-2 border-line bg-surface px-3 py-2"
  >
    <div class="t-micro flex min-w-0 flex-wrap items-center gap-x-3 gap-y-1 text-muted">
      <slot />
    </div>
    <div class="t-micro flex flex-wrap items-center gap-x-3 gap-y-1 text-muted">
      <slot name="end" />
    </div>
  </div>
</template>
