<script setup>
import { computed } from 'vue';

const props = defineProps({
  label: { type: String, required: true },
  tone: {
    type: String,
    default: 'neutral',
    validator: (v) => ['neutral', 'wait', 'ok', 'bad'].includes(v),
  },
});

// Kelas ditulis utuh agar terdeteksi oleh Tailwind.
const toneClass = computed(
  () =>
    ({
      neutral: 'bg-ivory text-ink',
      wait: 'bg-warn text-warn-ink',
      ok: 'bg-ok text-ok-ink',
      bad: 'bg-danger text-danger-ink',
    })[props.tone],
);
</script>

<template>
  <span
    class="inline-block rounded-full border border-ink px-3.5 py-1.5 text-sm font-semibold leading-snug"
    :class="toneClass"
  >
    {{ label }}
  </span>
</template>
