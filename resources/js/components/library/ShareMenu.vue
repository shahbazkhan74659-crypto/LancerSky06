<script setup>
// The Share pop-up of a work: a row of places to send the page's address to. Its own slot is the
// button that opens it. The four company marks are simple drawings made for this file.
import { PopoverContent, PopoverPortal, PopoverRoot, PopoverTrigger } from 'reka-ui'
import { ref } from 'vue'

import BaseIcon from '@/components/ui/BaseIcon.vue'
import { useClipboard } from '@/composables/useClipboard'

// `url` is the address to send when it is not the page being looked at.
const props = defineProps({
  title: { type: String, required: true },
  url: { type: String, default: '' },
})

const open = ref(false)
const copy = useClipboard()

const address = () => new URL(props.url || window.location.href, window.location.origin).href
const query = (values) => new URLSearchParams(values).toString()
const visit = (url) => window.open(url, '_blank', 'noopener,noreferrer')

const copyLink = () => copy(address(), 'Link copied')

// Instagram gives websites no share page. The link is copied first: a new tab would take the
// focus the clipboard needs.
async function instagram() {
  if (await copy(address(), 'Link copied. Paste it in Instagram.')) {
    visit('https://www.instagram.com/')
  }
}

async function more() {
  if (!navigator.share) return copyLink()
  try {
    await navigator.share({ title: props.title, url: address() })
  } catch (error) {
    if (error.name !== 'AbortError') copyLink() // closing the panel is not a failure
  }
}

const OPTIONS = [
  { id: 'copy', label: 'Copy link', icon: 'link', tile: 'bg-raised text-ink', run: copyLink },
  {
    id: 'instagram',
    label: 'Instagram',
    tile: 'bg-[#d62976] text-white',
    run: instagram,
  },
  {
    id: 'whatsapp',
    label: 'WhatsApp',
    tile: 'bg-[#25d366] text-white',
    run: () => visit(`https://wa.me/?${query({ text: `${props.title} ${address()}` })}`),
  },
  {
    id: 'x',
    label: 'X',
    tile: 'bg-black text-white',
    run: () => visit(`https://x.com/intent/post?${query({ text: props.title, url: address() })}`),
  },
  {
    id: 'facebook',
    label: 'Facebook',
    tile: 'bg-[#1877f2] text-white',
    run: () => visit(`https://www.facebook.com/sharer/sharer.php?${query({ u: address() })}`),
  },
  { id: 'more', label: 'More', icon: 'more_horiz', tile: 'bg-raised text-ink', run: more },
]

function choose(option) {
  open.value = false
  option.run()
}
</script>

<template>
  <PopoverRoot v-model:open="open">
    <PopoverTrigger as-child>
      <slot />
    </PopoverTrigger>
    <PopoverPortal>
      <PopoverContent
        align="end"
        :side-offset="8"
        :collision-padding="12"
        class="z-[1050] max-w-[calc(100vw-1.5rem)] border-2 border-line bg-surface p-4 shadow-modal"
        aria-label="Share"
      >
        <p class="t-label mb-4 text-center">Share</p>
        <ul class="flex flex-wrap justify-center gap-1">
          <li v-for="option in OPTIONS" :key="option.id">
            <button
              type="button"
              class="group flex w-18 flex-col items-center gap-2 py-1"
              @click="choose(option)"
            >
              <span
                class="flex size-12 items-center justify-center border-2 border-line group-hover:brightness-110"
                :class="option.tile"
              >
                <BaseIcon v-if="option.icon" :name="option.icon" :size="24" />
                <svg v-else viewBox="0 0 24 24" class="size-6" fill="none" aria-hidden="true">
                  <g v-if="option.id === 'instagram'" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="18" height="18" rx="5" />
                    <circle cx="12" cy="12" r="4" />
                    <circle cx="17.2" cy="6.8" r="0.6" />
                  </g>
                  <g v-else-if="option.id === 'whatsapp'">
                    <path
                      d="M12 3a9 9 0 0 0-7.800 13.500L3 21l4.600-1.200A9 9 0 1 0 12 3Z"
                      stroke="currentColor"
                      stroke-width="1.8"
                      stroke-linejoin="round"
                    />
                    <path
                      d="M9 7.500c-.700.400-1.200 1.200-1 2.200.600 3 3.300 5.700 6.300 6.300 1 .200 1.800-.300 2.200-1l-2.200-1.300-1 .900c-1.500-.600-2.700-1.800-3.300-3.300l.900-1L9.600 7.500Z"
                      fill="currentColor"
                    />
                  </g>
                  <g v-else-if="option.id === 'x'" stroke="currentColor">
                    <path d="M4.5 4 19.5 20" stroke-width="3.2" />
                    <path d="M19.5 4 4.5 20" stroke-width="1.6" />
                  </g>
                  <path
                    v-else
                    d="M14 21v-8h3l.5-3.5H14V7.6c0-1 .4-1.8 1.9-1.8h1.8V2.7c-.4-.1-1.5-.2-2.7-.2-2.7 0-4.5 1.6-4.5 4.6v2.4h-3V13h3v8z"
                    fill="currentColor"
                  />
                </svg>
              </span>
              <span class="text-xs text-muted group-hover:text-ink">{{ option.label }}</span>
            </button>
          </li>
        </ul>
      </PopoverContent>
    </PopoverPortal>
  </PopoverRoot>
</template>
