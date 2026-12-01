<script setup>
import { Head, Link } from '@inertiajs/vue3';
import ArtLine from '@/Components/ArtLine.vue';
import Btn from '@/Components/Btn.vue';
import Icon from '@/Components/Icon.vue';
import SipbarangSymbol from '@/Components/SipbarangSymbol.vue';

defineProps({
    registration: {
        type: Object,
        default: null,
    },
});
</script>

<template>
    <Head title="Pendaftaran Berhasil Dikirim" />
    <div class="min-h-screen bg-cream flex flex-col justify-between py-12 px-6">
        <div class="mx-auto w-full max-w-xl">
            <!-- Brand -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center gap-2.5">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-ink/10 bg-peach">
                        <SipbarangSymbol :size="24" />
                    </span>
                    <span class="font-serif text-2xl tracking-tight text-ink">SiPBarang</span>
                </div>
            </div>

            <!-- Card Sukses -->
            <div class="rounded-3xl border border-line bg-ivory p-8 sm:p-10 paper-shadow text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-sage/60 text-sage-ink mb-6">
                    <Icon name="check-circle" :size="34" />
                </div>

                <h1 class="font-serif text-3xl text-ink">Pendaftaran Berhasil Dikirim!</h1>
                <p class="mt-3 text-sm leading-relaxed text-muted">
                    Terima kasih telah mendaftar sebagai rekanan vendor di SiPBarang. Berkas pendaftaran perusahaan Anda telah tersimpan dengan aman di sistem kami.
                </p>

                <!-- Box Nomor Registrasi -->
                <div v-if="registration" class="mt-6 rounded-2xl border border-line/80 bg-peach/30 p-5">
                    <p class="text-xs font-semibold tracking-wider text-muted uppercase">Nomor Registrasi Anda</p>
                    <p class="mt-1 font-mono text-2xl font-bold tracking-tight text-ink">{{ registration.registration_number }}</p>
                    <p class="mt-1 text-xs text-muted">
                        {{ registration.company_name }} · PIC: {{ registration.pic_name }} ({{ registration.pic_email }})
                    </p>
                </div>

                <!-- Informasi Tahapan Selanjutnya -->
                <div class="mt-8 text-left space-y-4 rounded-2xl border border-line bg-cream/40 p-5">
                    <h3 class="text-xs font-semibold tracking-wider text-muted uppercase">Langkah Selanjutnya:</h3>
                    
                    <div class="flex items-start gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-terracotta text-ivory text-xs font-bold">1</span>
                        <div>
                            <p class="text-xs font-semibold text-ink">Verifikasi Email Anda</p>
                            <p class="text-[11px] text-muted">
                                Kami telah mengirimkan email berisi tautan verifikasi ke <strong>{{ registration?.pic_email || 'email PIC' }}</strong>. Silakan periksa folder kotak masuk atau spam Anda.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-peach border border-line text-ink text-xs font-bold">2</span>
                        <div>
                            <p class="text-xs font-semibold text-ink">Pemeriksaan oleh Super Admin</p>
                            <p class="text-[11px] text-muted">
                                Tim Super Admin akan memverifikasi legalitas NIB, NPWP, dan profil perusahaan Anda. Proses ini umumnya memakan waktu 1-2 hari kerja.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-peach border border-line text-ink text-xs font-bold">3</span>
                        <div>
                            <p class="text-xs font-semibold text-ink">Pemberitahuan & Akses Portal</p>
                            <p class="text-[11px] text-muted">
                                Anda akan menerima notifikasi hasil pemeriksaan melalui email. Setelah disetujui, Anda dapat langsung login dan mengakses portal vendor SiPBarang.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Aksi -->
                <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3">
                    <Btn :href="`/vendor-registration/status?number=${registration?.registration_number || ''}&email=${registration?.pic_email || ''}`" variant="primary" class="w-full sm:w-auto">
                        Cek Status Pendaftaran
                    </Btn>
                    <Btn href="/login" variant="secondary" class="w-full sm:w-auto">
                        Halaman Login
                    </Btn>
                </div>
            </div>

            <!-- Footer -->
            <p class="text-center text-xs text-muted mt-8">
                Simpan nomor registrasi Anda untuk memeriksa status pendaftaran berkala.
            </p>
        </div>
    </div>
</template>
