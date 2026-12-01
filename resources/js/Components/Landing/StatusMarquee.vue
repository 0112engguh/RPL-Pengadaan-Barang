<script setup>
import { statuses } from '@/data/landing';
</script>

<template>
  <section
    aria-label="Status pengadaan yang dilacak"
    class="group overflow-hidden bg-ink py-[18px] text-ivory"
  >
    <div
      class="flex w-max animate-marquee items-center gap-4 group-hover:[animation-play-state:paused]"
    >
      <!-- Daftar digandakan agar putaran -50% terlihat mulus; salinan kedua disembunyikan dari pembaca layar -->
      <span
        v-for="s in statuses"
        :key="`a-${s.label}`"
        class="inline-flex items-center gap-4 whitespace-nowrap text-base font-medium"
      >
        <span class="size-[7px] rounded-full bg-terra" aria-hidden="true"></span>{{ s.label }}
      </span>
      <span
        v-for="s in statuses"
        :key="`b-${s.label}`"
        aria-hidden="true"
        class="inline-flex items-center gap-4 whitespace-nowrap text-base font-medium"
      >
        <span class="size-[7px] rounded-full bg-terra"></span>{{ s.label }}
      </span>
    </div>
  </section>
</template>
