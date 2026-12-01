<script setup>
import SipbarangSymbol from '@/Components/SipbarangSymbol.vue';
const year = new Date().getFullYear();
</script>

<template>
  <footer class="border-t border-line pb-11 pt-9">
    <div
      class="mx-auto flex max-w-[1200px] flex-wrap items-start justify-between gap-x-10 gap-y-5 px-6"
    >
      <div>
        <div class="flex items-center gap-2.5">
          <SipbarangSymbol :size="28" />
          <span class="font-serif text-2xl">SiPBarang</span>
        </div>
        <p class="mt-1.5 text-sm text-muted">Sistem Informasi Pengadaan Barang</p>
      </div>
      <p class="max-w-[460px] text-sm leading-relaxed text-muted">
        Fokus pada siklus permintaan sampai penerimaan barang. Tidak mencakup modul pembayaran
        maupun akuntansi.
      </p>
      <p class="text-sm text-muted">&copy; {{ year }} SiPBarang</p>
    </div>
  </footer>
</template>
