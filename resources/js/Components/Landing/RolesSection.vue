<script setup>
import { computed, ref } from 'vue';
import CheckList from './CheckList.vue';
import SectionHeading from './SectionHeading.vue';
import { roles } from '@/data/landing';

const selected = ref(0);
const current = computed(() => roles[selected.value]);
</script>

<template>
  <section id="peran" class="pb-10 pt-24">
    <div class="mx-auto max-w-[1200px] px-6">
      <SectionHeading
        eyebrow="Peran pengguna"
        title="Lima peran, masing-masing dengan batas yang jelas."
        lead="Setiap pengguna hanya melihat menu, dashboard, dan tindakan yang sesuai kewenangannya. Pilih peran untuk melihat apa yang bisa dilakukan."
      />

      <div class="mt-12 flex flex-wrap items-start gap-7">
        <div
          role="group"
          aria-label="Pilih peran"
          class="flex min-w-60 flex-[0_1_300px] flex-col gap-2.5"
        >
          <button
            v-for="(role, i) in roles"
            :key="role.name"
            type="button"
            :aria-pressed="selected === i"
            class="min-h-12 cursor-pointer rounded-xl border px-[18px] py-3.5 text-left text-base font-semibold transition"
            :class="
              selected === i
                ? 'translate-x-1.5 border-ink bg-ink text-ivory'
                : 'border-line bg-ivory text-ink hover:border-terra'
            "
            @click="selected = i"
          >
            {{ role.name }}
          </button>
        </div>

        <div
          class="reveal min-w-0 flex-[1_1_440px] rounded-[20px] border border-line bg-ivory p-6 sm:p-10"
          aria-live="polite"
        >
          <h3 class="font-serif text-[clamp(1.75rem,2.5vw,1.875rem)] leading-[1.2]">
            {{ current.name }}
          </h3>
          <p class="mt-2.5 text-[17px] leading-relaxed text-muted">{{ current.dashboard }}</p>

          <div class="mt-6">
            <CheckList :items="current.duties" tone="peach" />
          </div>

          <div
            class="mt-7 rounded-xl border border-line bg-warn px-[18px] py-4 text-[15px] leading-relaxed text-warn-ink"
          >
            <strong>Batas peran.</strong> {{ current.limit }}
          </div>
        </div>
      </div>
    </div>
  </section>
</template>
