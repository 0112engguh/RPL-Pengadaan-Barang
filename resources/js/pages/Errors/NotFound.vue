<script setup>
import { Head, Link } from '@inertiajs/vue3';
import ArtLine from '@/Components/ArtLine.vue';

defineProps({
    message: { type: String, default: 'Halaman atau data yang Anda cari tidak ditemukan.' },
});
</script>

<template>
    <Head title="Tidak ditemukan" />
    <div class="flex min-h-screen items-center justify-center bg-cream px-5 py-12">
        <div class="w-full max-w-lg rounded-3xl border border-line bg-ivory p-8 text-center paper-shadow">
            <ArtLine variant="notfound" class="mx-auto h-48 w-auto" />
            <p class="mt-6 text-[11px] font-semibold tracking-[0.16em] text-terracotta uppercase">404 · Tidak ditemukan</p>
            <h1 class="mt-2 text-3xl text-ink">Sepertinya halaman ini sudah pindah</h1>
            <p class="mt-3 text-sm leading-relaxed text-muted">{{ message }}</p>
            <div class="mt-7 flex flex-wrap justify-center gap-2.5">
                <Link href="/dashboard" class="inline-flex items-center justify-center rounded-xl border border-ink bg-ink px-4 py-2.5 text-sm font-medium text-ivory transition hover:bg-ink/90">
                    Kembali ke dashboard
                </Link>
                <Link href="/login" class="inline-flex items-center justify-center rounded-xl border border-line bg-ivory px-4 py-2.5 text-sm font-medium text-ink transition hover:border-terracotta/60 hover:bg-peach/40">
                    Halaman masuk
                </Link>
            </div>
        </div>
    </div>
</template>
