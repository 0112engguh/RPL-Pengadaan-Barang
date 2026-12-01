<script setup>
import SectionHeading from './SectionHeading.vue';
import { securityPoints } from '@/data/landing';
</script>

<template>
  <section id="keamanan" class="pt-24">
    <div class="bg-ink py-24 text-ivory">
      <div class="mx-auto flex max-w-[1200px] flex-wrap items-start gap-14 px-6">
        <div class="min-w-0 flex-[1_1_380px]">
          <SectionHeading
            dark
            eyebrow="Keamanan dan jejak audit"
            title="Hak akses dijaga di server, bukan sekadar disembunyikan di menu."
            lead="Pembatasan akses, validasi, dan transisi status berjalan di backend, sehingga tidak bisa dilewati lewat tampilan."
          />
        </div>

        <ul class="flex min-w-0 flex-[1_1_440px] flex-wrap gap-4">
          <li
            v-for="p in securityPoints"
            :key="p.title"
            class="reveal min-w-0 flex-[1_1_260px] rounded-2xl border border-[#4a3d31] p-[22px]"
          >
            <h3 class="text-[17px] font-bold text-peach">{{ p.title }}</h3>
            <p class="mt-2 text-[15px] leading-relaxed text-line">{{ p.body }}</p>
          </li>
        </ul>
      </div>
    </div>
  </section>
</template>
