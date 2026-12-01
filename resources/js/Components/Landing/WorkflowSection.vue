<script setup>
import CheckList from './CheckList.vue';
import SectionHeading from './SectionHeading.vue';
import { steps } from '@/data/landing';
</script>

<template>
  <section id="alur" class="pb-10 pt-20">
    <div class="mx-auto max-w-[1200px] px-6">
      <SectionHeading
        eyebrow="Alur kerja"
        title="Satu alur dengan empat tahap yang jelas."
        lead="Setiap tahap punya penanggung jawab, status, dan catatan sendiri. Anda selalu tahu pengadaan sedang berada di mana."
      />

      <div class="mt-[72px] flex flex-col gap-24">
        <!-- Tahap genap menukar posisi teks dan ilustrasi -->
        <article
          v-for="(step, i) in steps"
          :key="step.no"
          class="flex flex-wrap items-center gap-12"
          :class="i % 2 === 1 ? 'flex-row-reverse' : 'flex-row'"
        >
          <div class="reveal min-w-0 flex-[1_1_380px]">
            <div class="font-serif text-6xl leading-none text-terra" aria-hidden="true">
              {{ step.no }}
            </div>
            <h3 class="mt-2 font-serif text-[clamp(1.75rem,2.6vw,1.875rem)] leading-[1.2]">
              {{ step.title }}
            </h3>
            <p class="mt-4 text-[17px] leading-relaxed text-muted">{{ step.body }}</p>
            <div class="mt-6">
              <CheckList :items="step.bullets" />
            </div>
          </div>

          <div class="reveal mx-auto min-w-0 max-w-[540px] flex-[1_1_380px]">
            <div class="rounded-[20px] border border-line bg-ivory p-4">
              <img
                :src="step.image.src"
                :alt="step.image.alt"
                class="block h-auto w-full animate-bob"
                width="480"
                height="360"
                loading="lazy"
              />
            </div>
          </div>
        </article>
      </div>
    </div>
  </section>
</template>
