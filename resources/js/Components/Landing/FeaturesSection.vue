<script setup>
import SectionHeading from './SectionHeading.vue';
import { features } from '@/data/landing';
</script>

<template>
  <section id="fitur" class="pb-10 pt-24">
    <div class="mx-auto max-w-[1200px] px-6">
      <SectionHeading
        eyebrow="Fitur utama"
        title="Semua yang dibutuhkan dari permintaan sampai penerimaan."
      />

      <ul class="mt-12 flex flex-wrap gap-5">
        <li
          v-for="f in features"
          :key="f.title"
          class="reveal min-w-0 flex-[1_1_320px] rounded-2xl border border-line bg-ivory p-7 transition hover:-translate-y-1 hover:border-terra"
        >
          <div class="flex size-[52px] items-center justify-center rounded-[14px] bg-peach">
            <svg
              width="26"
              height="26"
              viewBox="0 0 24 24"
              fill="none"
              class="stroke-ink"
              stroke-width="2"
              stroke-linecap="round"
              stroke-linejoin="round"
              aria-hidden="true"
            >
              <path v-for="d in f.icon" :key="d" :d="d" />
            </svg>
          </div>
          <h3 class="mt-5 text-xl font-bold">{{ f.title }}</h3>
          <p class="mt-2.5 leading-relaxed text-muted">{{ f.body }}</p>
        </li>
      </ul>
    </div>
  </section>
</template>
