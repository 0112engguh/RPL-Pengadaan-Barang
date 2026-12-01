<script setup>
import { ref } from 'vue';
import { navLinks } from '@/data/landing';
import SipbarangSymbol from '@/Components/SipbarangSymbol.vue';

const menuOpen = ref(false);
</script>

<template>
  <header class="sticky top-0 z-20 border-b border-line bg-cream">
    <div
      class="mx-auto flex max-w-[1200px] flex-wrap items-center justify-between gap-x-6 gap-y-3 px-6 py-3"
    >
      <a
        href="#atas"
        class="flex min-h-11 shrink-0 items-center gap-2.5"
        aria-label="SiPBarang, ke atas halaman"
      >
        <SipbarangSymbol :size="32" />
        <span class="font-serif text-[22px] tracking-tight sm:text-[26px]">SiPBarang</span>
      </a>

      <nav
        aria-label="Navigasi utama"
        class="hidden flex-wrap gap-x-7 gap-y-1 text-[15px] font-medium text-muted md:flex"
      >
        <a
          v-for="link in navLinks"
          :key="link.href"
          :href="link.href"
          class="border-b-2 border-transparent px-1 py-2 transition-colors hover:border-terra hover:text-ink"
        >
          {{ link.label }}
        </a>
      </nav>

      <a
        href="#mulai"
        class="hidden min-h-11 items-center rounded-full bg-ink px-[22px] py-3 text-[15px] font-semibold text-ivory transition hover:-translate-y-0.5 hover:bg-[#2c241c] md:inline-flex"
      >
        Mulai sekarang
      </a>

      <button
        type="button"
        class="-mr-2 inline-flex min-h-11 min-w-11 items-center justify-center rounded-full text-ink transition-colors hover:bg-peach md:hidden"
        :aria-expanded="menuOpen"
        aria-controls="menu-mobile"
        :aria-label="menuOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
        @click="menuOpen = !menuOpen"
      >
        <svg
          v-if="!menuOpen"
          width="26"
          height="26"
          viewBox="0 0 26 26"
          fill="none"
          aria-hidden="true"
        >
          <path
            d="M4 8.5h18M4 14.5h18M4 20.5h18"
            class="stroke-ink"
            stroke-width="2.2"
            stroke-linecap="round"
          />
        </svg>
        <svg v-else width="26" height="26" viewBox="0 0 26 26" fill="none" aria-hidden="true">
          <path
            d="M6.5 6.5l13 13M19.5 6.5l-13 13"
            class="stroke-ink"
            stroke-width="2.2"
            stroke-linecap="round"
          />
        </svg>
      </button>
    </div>

    <Transition
      enter-active-class="transition duration-200 ease-out"
      enter-from-class="opacity-0 -translate-y-2"
      leave-active-class="transition duration-150 ease-in"
      leave-to-class="opacity-0 -translate-y-2"
    >
      <div
        v-show="menuOpen"
        id="menu-mobile"
        class="border-t border-line px-6 pb-4 pt-1 md:hidden"
      >
        <nav aria-label="Navigasi utama" class="flex flex-col">
          <a
            v-for="link in navLinks"
            :key="link.href"
            :href="link.href"
            class="flex min-h-11 items-center border-b border-line text-[16px] font-medium text-muted transition-colors hover:text-ink"
            @click="menuOpen = false"
          >
            {{ link.label }}
          </a>
          <a
            href="#mulai"
            class="mt-4 inline-flex min-h-11 items-center justify-center rounded-full bg-ink px-[22px] py-3 text-[15px] font-semibold text-ivory transition hover:bg-[#2c241c]"
            @click="menuOpen = false"
          >
            Mulai sekarang
          </a>
        </nav>
      </div>
    </Transition>
  </header>
</template>
