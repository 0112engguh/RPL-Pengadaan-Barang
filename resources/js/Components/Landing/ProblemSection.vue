<script setup>
import { illustrations, problems } from '@/data/landing';
</script>

<template>
  <section class="pb-10 pt-24">
    <div class="mx-auto flex max-w-[1200px] flex-wrap items-center gap-12 px-6">
      <div class="reveal mx-auto min-w-0 max-w-[520px] flex-[1_1_360px]">
        <div class="rounded-[20px] border border-line bg-ivory p-4">
          <img
            :src="illustrations.boxes.src"
            :alt="illustrations.boxes.alt"
            class="block h-auto w-full animate-bob"
            width="480"
            height="360"
            loading="lazy"
          />
        </div>
      </div>

      <div class="min-w-0 flex-[1_1_440px]">
        <p class="reveal text-sm font-bold uppercase tracking-[0.08em] text-terra-dark">
          Masalah yang sering terjadi
        </p>
        <h2
          class="reveal mt-3.5 font-serif text-[clamp(1.75rem,3.1vw,2.3rem)] leading-[1.14] tracking-tight"
        >
          Pengadaan manual itu mudah tercecer.
        </h2>

        <ul class="mt-8 flex flex-col gap-3.5">
          <li
            v-for="p in problems"
            :key="p.title"
            class="reveal rounded-2xl border border-line bg-ivory px-6 py-[22px] transition hover:-translate-y-1 hover:border-terra"
          >
            <h3 class="text-xl font-bold leading-snug">{{ p.title }}</h3>
            <p class="mt-2 leading-relaxed text-muted">{{ p.body }}</p>
          </li>
        </ul>
      </div>
    </div>
  </section>
</template>
