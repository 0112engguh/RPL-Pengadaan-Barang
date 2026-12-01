<script setup>
import { illustrations } from '@/data/landing';

defineProps({
  loginUrl: { type: String, required: true },
});
</script>

<template>
  <section id="mulai" class="pb-24 pt-20">
    <div class="mx-auto max-w-[1200px] px-6">
      <div
        class="reveal flex flex-wrap items-center gap-10 rounded-[28px] border-[1.5px] border-ink bg-peach p-7 sm:p-12 lg:p-16"
      >
        <div class="min-w-0 flex-[1_1_380px]">
          <h2 class="font-serif text-[clamp(1.75rem,3.4vw,2.5rem)] leading-[1.14] tracking-tight">
            Mulai dari pengajuan pertama.
          </h2>
          <p class="mt-[18px] max-w-[480px] text-lg leading-relaxed text-[#4a3a2c]">
            Masuk dengan akun sesuai peran Anda dan buat Purchase Request pertama. Setiap langkah
            berikutnya tercatat otomatis.
          </p>
          <div class="mt-8 flex flex-wrap gap-3.5">
            <a
              :href="loginUrl"
              class="inline-flex min-h-11 items-center rounded-full bg-ink px-[30px] py-4 text-base font-semibold text-ivory transition hover:-translate-y-0.5 hover:bg-[#2c241c]"
            >
              Masuk ke SiPBarang
            </a>
            <a
              href="#alur"
              class="inline-flex min-h-11 items-center rounded-full border border-ink bg-ivory px-[30px] py-4 text-base font-semibold text-ink transition hover:-translate-y-0.5 hover:bg-cream"
            >
              Pelajari alurnya
            </a>
          </div>
        </div>

        <div class="mx-auto min-w-0 max-w-[420px] flex-[1_1_300px]">
          <img
            :src="illustrations.emptyBox.src"
            :alt="illustrations.emptyBox.alt"
            class="block h-auto w-full animate-bob"
            width="480"
            height="360"
            loading="lazy"
          />
        </div>
      </div>
    </div>
  </section>
</template>
