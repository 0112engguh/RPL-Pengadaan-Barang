<script setup>
import SectionHeading from './SectionHeading.vue';
import StatusBadge from './StatusBadge.vue';
import { phases, statuses } from '@/data/landing';

// Ambil tone dari sumber tunggal (daftar statuses) agar tidak ada duplikasi.
const toneOf = (label) => statuses.find((s) => s.label === label)?.tone ?? 'neutral';
</script>

<template>
  <section class="pb-10 pt-24">
    <div class="mx-auto max-w-[1200px] px-6">
      <SectionHeading
        eyebrow="Siklus status"
        title="Setiap status punya arti. Setiap perpindahan divalidasi."
        lead="Status berubah hanya jika peran dan status sebelumnya mengizinkan, dan selalu ditampilkan dengan label, bukan hanya warna."
      />

      <div class="mt-12 flex flex-wrap gap-5">
        <div
          v-for="phase in phases"
          :key="phase.no"
          class="reveal min-w-0 flex-[1_1_250px] rounded-2xl border border-line bg-ivory p-6 transition hover:-translate-y-1 hover:border-terra"
        >
          <div class="flex items-center gap-2.5">
            <span class="font-serif text-[28px] leading-none text-terra" aria-hidden="true">
              {{ phase.no }}
            </span>
            <h3 class="text-[17px] font-bold">{{ phase.title }}</h3>
          </div>
          <ul class="mt-[18px] flex flex-col items-start gap-2.5">
            <li v-for="label in phase.items" :key="label">
              <StatusBadge :label="label" :tone="toneOf(label)" />
            </li>
          </ul>
        </div>
      </div>
    </div>
  </section>
</template>
