<script setup>
import { illustrations } from '@/data/landing';
</script>

<template>
  <section class="overflow-hidden pb-20 pt-16">
    <div class="mx-auto flex max-w-[1200px] flex-wrap items-center gap-12 px-6">
      <div class="min-w-0 flex-[1_1_460px]">
        <div
          class="inline-flex animate-fade-up items-center gap-2 rounded-full border border-line bg-ivory px-4 py-2 text-sm font-semibold text-muted [animation-delay:.05s]"
        >
          <span class="size-2 rounded-full bg-terra" aria-hidden="true"></span>
          Sistem Informasi Pengadaan Barang
        </div>

        <h1
          class="mt-6 animate-fade-up font-serif text-[clamp(1.875rem,4.4vw,3.4rem)] leading-[1.06] tracking-[-0.02em] [animation-delay:.15s]"
        >
          Pengadaan barang yang
          <span class="relative inline-block">
            rapi
            <svg
              class="absolute -bottom-1.5 left-0 h-3 w-full"
              viewBox="0 0 200 12"
              preserveAspectRatio="none"
              aria-hidden="true"
            >
              <path
                class="draw-line animate-draw"
                pathLength="1"
                d="M2 8C40 2 80 11 120 5S180 4 198 7"
                fill="none"
                stroke="#C87955"
                stroke-width="4"
                stroke-linecap="round"
              />
            </svg> </span
          >, dari pengajuan sampai barang diterima.
        </h1>

        <p
          class="mt-7 max-w-[540px] animate-fade-up text-[19px] leading-relaxed text-muted [animation-delay:.3s]"
        >
          SiPBarang menyatukan pengajuan, persetujuan, vendor, Purchase Order, dan penerimaan
          barang dalam satu alur yang bisa dilacak. Tidak ada lagi catatan yang tercecer di chat,
          kertas, dan spreadsheet.
        </p>

        <div class="mt-9 flex animate-fade-up flex-wrap gap-3.5 [animation-delay:.45s]">
          <a
            href="#mulai"
            class="inline-flex min-h-11 items-center rounded-full bg-ink px-7 py-4 text-base font-semibold text-ivory transition hover:-translate-y-0.5 hover:bg-[#2c241c]"
          >
            Mulai dari pengajuan pertama
          </a>
          <a
            href="#alur"
            class="inline-flex min-h-11 items-center rounded-full border border-line bg-ivory px-7 py-4 text-base font-semibold text-ink transition hover:-translate-y-0.5 hover:bg-peach"
          >
            Lihat alur kerjanya
          </a>
        </div>

        <p class="mt-8 animate-fade-up text-sm leading-relaxed text-muted [animation-delay:.6s]">
          Untuk lima peran: Unit Kerja, Approver, Staff Pengadaan, Vendor, dan Super Admin.
        </p>
      </div>

      <div
        class="relative mx-auto min-w-0 max-w-[580px] flex-[1_1_420px] animate-fade-up [animation-delay:.25s]"
      >
        <div class="animate-bob">
          <img
            :src="illustrations.office.src"
            :alt="illustrations.office.alt"
            class="block h-auto w-full"
            width="480"
            height="360"
          />
        </div>

        <div
          class="absolute right-0 top-[2%] animate-float rounded-full border-[1.5px] border-ink bg-warn px-4 py-2 text-sm font-semibold text-warn-ink"
        >
          <span class="inline-block animate-pop [animation-delay:1s]">Menunggu Persetujuan</span>
        </div>
        <div
          class="absolute bottom-[12%] left-0 animate-float rounded-full border-[1.5px] border-ink bg-ok px-4 py-2 text-sm font-semibold text-ok-ink [animation-duration:6s]"
        >
          <span class="inline-block animate-pop [animation-delay:1.3s]">Disetujui</span>
        </div>
        <div
          class="absolute bottom-[2%] right-[6%] animate-float rounded-full border-[1.5px] border-ink bg-ivory px-4 py-2 text-sm font-semibold text-ink [animation-duration:5.5s]"
        >
          <span class="inline-block animate-pop [animation-delay:1.6s]">PO Dibuat</span>
        </div>
      </div>
    </div>
  </section>
</template>
