<script setup>
defineProps({
  items: { type: Array, required: true },
  /** 'ok' (hijau lembut) atau 'peach' */
  tone: { type: String, default: 'ok' },
});
</script>

<template>
  <ul class="flex flex-col gap-3 text-base leading-snug">
    <li v-for="item in items" :key="item" class="flex gap-3">
      <svg
        class="mt-px size-[22px] flex-none"
        viewBox="0 0 22 22"
        fill="none"
        aria-hidden="true"
      >
        <circle
          cx="11"
          cy="11"
          r="10"
          class="stroke-ink"
          :class="tone === 'peach' ? 'fill-peach' : 'fill-ok'"
          stroke-width="1.6"
        />
        <path
          d="M6.5 11.5l3 3 6-7"
          class="stroke-ink"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
        />
      </svg>
      <span>{{ item }}</span>
    </li>
  </ul>
</template>
