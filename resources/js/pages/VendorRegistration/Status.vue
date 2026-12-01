<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3';
import Btn from '@/Components/Btn.vue';
import FormField from '@/Components/FormField.vue';
import TextInput from '@/Components/TextInput.vue';
import SipbarangSymbol from '@/Components/SipbarangSymbol.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import SectionCard from '@/Components/SectionCard.vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    initialRegistration: {
        type: Object,
        default: null,
    },
    initialFilters: {
        type: Object,
        default: () => ({ number: '', email: '' }),
    },
});

const searchForm = useForm({
    registration_number: props.initialFilters.number || '',
    email: props.initialFilters.email || '',
});

function submitSearch() {
    searchForm.post('/vendor-registration/status');
}
</script>

<template>
    <Head title="Status Pendaftaran Vendor" />
    <div class="min-h-screen bg-cream py-10 px-5 sm:px-8">
        <div class="mx-auto max-w-4xl">
            <!-- Header Navigasi -->
            <div class="mb-8 flex flex-wrap items-center justify-between gap-4 border-b border-line pb-4">
                <Link href="/" class="flex items-center gap-2.5">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-ink/10 bg-peach">
                        <SipbarangSymbol :size="24" />
                    </span>
                    <div>
                        <p class="font-serif text-xl font-bold text-ink">SiPBarang</p>
                        <p class="text-[10px] tracking-wider text-muted uppercase">Pelacakan Registrasi Vendor</p>
                    </div>
                </Link>

                <div class="flex items-center gap-2.5">
                    <Link href="/vendor-registration" class="text-xs font-semibold text-terracotta hover:underline">
                        + Pendaftaran Baru
                    </Link>
                    <span class="text-muted text-xs">·</span>
                    <Link href="/login" class="text-xs text-muted hover:text-ink hover:underline">
                        Masuk Portal
                    </Link>
                </div>
            </div>

            <!-- Form Pencarian Status -->
            <div class="rounded-2xl border border-line bg-ivory p-6 paper-shadow">
                <h1 class="text-xl font-serif text-ink">Cek Status Pendaftaran Vendor</h1>
                <p class="mt-1 text-xs text-muted">Masukkan nomor pendaftaran dan alamat email yang Anda gunakan saat mendaftar.</p>

                <form class="mt-4 grid gap-4 sm:grid-cols-[1.2fr_1.5fr_auto] sm:items-end" @submit.prevent="submitSearch">
                    <FormField label="Nomor Registrasi" for="reg_no" :error="searchForm.errors.registration_number">
                        <TextInput id="reg_no" v-model="searchForm.registration_number" placeholder="Contoh: VREG-20261111-XXXX" :error="searchForm.errors.registration_number" />
                    </FormField>

                    <FormField label="Email Perusahaan / PIC" for="email" :error="searchForm.errors.email">
                        <TextInput id="email" v-model="searchForm.email" type="email" placeholder="nama@perusahaan.co.id" :error="searchForm.errors.email" />
                    </FormField>

                    <Btn type="submit" variant="primary" :disabled="searchForm.processing" class="h-11">
                        {{ searchForm.processing ? 'Mencari…' : 'Periksa Status' }}
                        <Icon v-if="!searchForm.processing" name="search" :size="16" />
                    </Btn>
                </form>
            </div>

            <!-- ============================================================== -->
            <!-- HASIL PENCARIAN STATUS PENDAFTARAN -->
            <!-- ============================================================== -->
            <div v-if="initialRegistration" class="mt-8 space-y-6">
                <!-- Status Banner -->
                <div class="rounded-2xl border border-line bg-ivory p-6 paper-shadow">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-line/70 pb-4">
                        <div>
                            <span class="text-[11px] font-semibold tracking-wider text-muted uppercase">Pendaftaran Vendor</span>
                            <h2 class="text-2xl font-serif text-ink">{{ initialRegistration.company_name }}</h2>
                            <p class="font-mono text-xs text-muted mt-0.5">No. Reg: {{ initialRegistration.registration_number }} · Tanggal: {{ initialRegistration.created_at }}</p>
                        </div>

                        <div class="flex items-center gap-3">
                            <StatusBadge :status="initialRegistration.status" :label="initialRegistration.status_label" class="text-xs px-3 py-1.5" />
                        </div>
                    </div>

                    <!-- Callout Info Berdasarkan Status -->
                    <div v-if="initialRegistration.status === 'pending'" class="mt-4 rounded-xl border border-amber-ink/20 bg-amber-soft/50 p-4">
                        <div class="flex items-start gap-3">
                            <Icon name="clock" :size="20" class="text-amber-ink shrink-0 mt-0.5" />
                            <div>
                                <p class="text-xs font-semibold text-amber-ink">Pendaftaran Baru (Menunggu Peninjauan)</p>
                                <p class="text-xs text-ink/80 mt-0.5">
                                    Berkas Anda telah diterima dan sedang dalam antrean pemeriksaan oleh tim Super Admin.
                                    <span v-if="!initialRegistration.is_email_verified" class="block mt-1 font-semibold text-terracotta">
                                        Perhatian: Email PIC belum diverifikasi. Silakan periksa inbox/spam email Anda untuk melakukan verifikasi email.
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div v-else-if="initialRegistration.status === 'revision_required'" class="mt-4 rounded-xl border border-amber-ink/30 bg-amber-soft p-5">
                        <div class="flex items-start gap-3">
                            <Icon name="alert-triangle" :size="22" class="text-amber-ink shrink-0 mt-0.5" />
                            <div class="space-y-2 flex-1">
                                <p class="text-sm font-bold text-amber-ink">Perlu Perbaikan Data / Dokumen</p>
                                <p class="text-xs text-ink">Super Admin meminta Anda untuk memperbaiki data atau mengunggah ulang dokumen dengan catatan:</p>
                                <div class="rounded-lg border border-amber-ink/20 bg-ivory p-3 text-xs italic text-ink">
                                    "{{ initialRegistration.revision_notes }}"
                                </div>
                                <div class="pt-1">
                                    <Btn :href="`/vendor-registration/revision/${initialRegistration.registration_number}?email=${initialRegistration.company_email}`" variant="terracotta" size="sm">
                                        Perbaiki & Kirim Ulang Berkas &rarr;
                                    </Btn>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div v-else-if="initialRegistration.status === 'approved'" class="mt-4 rounded-xl border border-sage-ink/20 bg-sage/60 p-5">
                        <div class="flex items-start gap-3">
                            <Icon name="check-circle" :size="22" class="text-sage-ink shrink-0 mt-0.5" />
                            <div class="flex-1 space-y-2">
                                <p class="text-sm font-bold text-sage-ink">Selamat! Pendaftaran Anda Telah Disetujui</p>
                                <p class="text-xs text-ink">
                                    Perusahaan Anda kini resmi terdaftar sebagai vendor di SiPBarang. Anda dapat masuk ke Portal Vendor menggunakan email <strong>{{ initialRegistration.pic_email }}</strong> dan password yang Anda buat saat mendaftar.
                                </p>
                                <div class="pt-1">
                                    <Btn href="/login" variant="primary" size="sm">
                                        Masuk ke Portal Vendor &rarr;
                                    </Btn>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div v-else-if="initialRegistration.status === 'rejected'" class="mt-4 rounded-xl border border-red-ink/20 bg-red-soft p-5">
                        <div class="flex items-start gap-3">
                            <Icon name="x" :size="22" class="text-red-ink shrink-0 mt-0.5" />
                            <div class="space-y-2">
                                <p class="text-sm font-bold text-red-ink">Pendaftaran Ditolak</p>
                                <p class="text-xs text-ink">Mohon maaf, pendaftaran vendor perusahaan Anda tidak disetujui karena alasan berikut:</p>
                                <div class="rounded-lg border border-red-ink/20 bg-ivory p-3 text-xs italic text-red-ink font-medium">
                                    "{{ initialRegistration.rejection_reason }}"
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Info Perusahaan & PIC -->
                <div class="grid gap-6 md:grid-cols-2">
                    <SectionCard title="Data Perusahaan" subtitle="Informasi legalitas yang didaftarkan">
                        <dl class="space-y-2.5 text-xs">
                            <div class="flex justify-between border-b border-line/60 pb-1.5">
                                <dt class="text-muted">Badan Usaha</dt>
                                <dd class="font-medium text-ink">{{ initialRegistration.business_type }}</dd>
                            </div>
                            <div class="flex justify-between border-b border-line/60 pb-1.5">
                                <dt class="text-muted">NPWP</dt>
                                <dd class="font-mono font-medium text-ink">{{ initialRegistration.npwp }}</dd>
                            </div>
                            <div class="flex justify-between border-b border-line/60 pb-1.5">
                                <dt class="text-muted">NIB</dt>
                                <dd class="font-mono font-medium text-ink">{{ initialRegistration.nib }}</dd>
                            </div>
                            <div class="flex justify-between border-b border-line/60 pb-1.5">
                                <dt class="text-muted">Email Perusahaan</dt>
                                <dd class="font-medium text-ink">{{ initialRegistration.company_email }}</dd>
                            </div>
                            <div class="flex justify-between border-b border-line/60 pb-1.5">
                                <dt class="text-muted">Telepon</dt>
                                <dd class="font-medium text-ink">{{ initialRegistration.company_phone }}</dd>
                            </div>
                            <div class="pt-1">
                                <dt class="text-muted mb-1">Alamat</dt>
                                <dd class="text-ink leading-relaxed">{{ initialRegistration.address }}</dd>
                            </div>
                        </dl>
                    </SectionCard>

                    <SectionCard title="Penanggung Jawab & Kontak" subtitle="Data PIC pengelola akun">
                        <dl class="space-y-2.5 text-xs">
                            <div class="flex justify-between border-b border-line/60 pb-1.5">
                                <dt class="text-muted">Nama Lengkap PIC</dt>
                                <dd class="font-medium text-ink">{{ initialRegistration.pic_name }}</dd>
                            </div>
                            <div class="flex justify-between border-b border-line/60 pb-1.5">
                                <dt class="text-muted">Jabatan</dt>
                                <dd class="font-medium text-ink">{{ initialRegistration.pic_position }}</dd>
                            </div>
                            <div class="flex justify-between border-b border-line/60 pb-1.5">
                                <dt class="text-muted">Email Login</dt>
                                <dd class="font-medium text-ink font-semibold">{{ initialRegistration.pic_email }}</dd>
                            </div>
                            <div class="flex justify-between border-b border-line/60 pb-1.5">
                                <dt class="text-muted">Nomor WhatsApp / HP</dt>
                                <dd class="font-medium text-ink">{{ initialRegistration.pic_phone }}</dd>
                            </div>
                            <div class="flex justify-between border-b border-line/60 pb-1.5">
                                <dt class="text-muted">Status Email PIC</dt>
                                <dd>
                                    <span v-if="initialRegistration.is_email_verified" class="inline-flex items-center gap-1 text-sage-ink font-semibold">
                                        <Icon name="check-circle" :size="14" /> Terverifikasi ({{ initialRegistration.email_verified_at }})
                                    </span>
                                    <span v-else class="inline-flex items-center gap-1 text-amber-ink font-semibold">
                                        <Icon name="clock" :size="14" /> Belum Terverifikasi
                                    </span>
                                </dd>
                            </div>
                        </dl>
                    </SectionCard>
                </div>

                <!-- Dokumen yang Diunggah -->
                <SectionCard title="Dokumen Persyaratan" subtitle="Berkas yang telah diunggah">
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div v-for="doc in initialRegistration.documents" :key="doc.id" class="flex items-center justify-between rounded-xl border border-line bg-cream/40 p-3.5">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <Icon name="file-text" :size="18" class="text-terracotta shrink-0" />
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-semibold text-ink">{{ doc.type_label }}</p>
                                    <p class="truncate text-[11px] text-muted">{{ doc.file_name }} ({{ doc.file_size }})</p>
                                </div>
                            </div>
                            <a :href="doc.download_url" class="shrink-0 rounded-lg border border-line bg-ivory px-2.5 py-1 text-[11px] font-medium text-ink hover:bg-peach/50 transition">
                                Unduh
                            </a>
                        </div>
                    </div>
                </SectionCard>

                <!-- Riwayat & Timeline Pemeriksaan -->
                <SectionCard title="Riwayat Pemeriksaan" subtitle="Catatan kronologis proses verifikasi berkas">
                    <div class="relative pl-6 space-y-6 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-line">
                        <div v-for="hist in initialRegistration.histories" :key="hist.id" class="relative">
                            <span class="absolute -left-6 top-1 flex h-4 w-4 items-center justify-center rounded-full bg-terracotta ring-4 ring-ivory" />
                            <div>
                                <div class="flex items-baseline gap-2">
                                    <p class="text-xs font-bold text-ink">{{ hist.action_label }}</p>
                                    <span class="text-[11px] text-muted">· {{ hist.created_at }}</span>
                                </div>
                                <p class="text-xs text-muted mt-0.5">Oleh: {{ hist.user_name }}</p>
                                <p v-if="hist.note" class="mt-1 text-xs text-ink bg-cream/50 rounded-lg p-2 border border-line/60">
                                    {{ hist.note }}
                                </p>
                            </div>
                        </div>
                    </div>
                </SectionCard>
            </div>
        </div>
    </div>
</template>
