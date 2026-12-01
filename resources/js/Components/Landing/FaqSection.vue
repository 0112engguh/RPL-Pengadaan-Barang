<script setup>
import SectionHeading from './SectionHeading.vue';
import { faqs } from '@/data/landing';
</script>

<template>
  <section id="faq" class="pb-10 pt-24">
    <div class="mx-auto max-w-[880px] px-6">
      <SectionHeading eyebrow="Pertanyaan umum" title="Yang sering ditanyakan." />

      <div class="mt-10 flex flex-col gap-3">
        <!-- <details> bawaan browser: dapat diakses keyboard dan pembaca layar tanpa JavaScript -->
        <details
          v-for="(item, i) in faqs"
          :key="item.q"
          :open="i === 0"
          class="group reveal rounded-[14px] border border-line bg-ivory px-6 transition-colors open:border-terra"
        >
          <summary
            class="flex min-h-11 cursor-pointer list-none items-center justify-between gap-4 py-5 text-lg font-semibold [&::-webkit-details-marker]:hidden"
          >
            {{ item.q }}
            <svg
              class="size-6 flex-none stroke-terra-dark transition-transform duration-200 group-open:rotate-45"
              viewBox="0 0 24 24"
              fill="none"
              stroke-width="2.2"
              stroke-linecap="round"
              aria-hidden="true"
            >
              <path d="M12 5v14M5 12h14" />
            </svg>
          </summary>
          <p class="max-w-[760px] pb-[22px] leading-relaxed text-muted">{{ item.a }}</p>
        </details>
      </div>
    </div>
  </section>
</template>
