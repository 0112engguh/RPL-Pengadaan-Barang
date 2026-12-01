<script setup>
defineProps({
  eyebrow: { type: String, required: true },
  title: { type: String, required: true },
  lead: { type: String, default: '' },
  /** true bila dipakai di atas latar gelap */
  dark: { type: Boolean, default: false },
});
</script>

<template>
  <div class="max-w-3xl">
    <p
      class="reveal text-sm font-bold uppercase tracking-[0.08em]"
      :class="dark ? 'text-terra' : 'text-terra-dark'"
    >
      {{ eyebrow }}
    </p>
    <h2
      class="reveal mt-3.5 font-serif text-[clamp(1.75rem,3.1vw,2.3rem)] leading-[1.14] tracking-tight"
    >
      {{ title }}
    </h2>
    <p
      v-if="lead"
      class="reveal mt-[18px] text-lg leading-relaxed"
      :class="dark ? 'text-line' : 'text-muted'"
    >
      {{ lead }}
    </p>
  </div>
</template>
