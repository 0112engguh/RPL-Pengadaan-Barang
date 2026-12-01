<script setup>
import { computed, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import StatCard from '@/Components/StatCard.vue';
import SectionCard from '@/Components/SectionCard.vue';
import DataTable from '@/Components/DataTable.vue';
import EmptyState from '@/Components/EmptyState.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import Btn from '@/Components/Btn.vue';
import Icon from '@/Components/Icon.vue';
import { rupiah } from '@/lib/status';

const props = defineProps({
    stats: { type: Object, required: true },
    recent: { type: Array, default: () => [] },
    registration: { type: Object, default: null },
    vendor: { type: Object, default: null },
});

const activeTab = ref('dashboard');
const user = computed(() => usePage().props.auth.user);

const columns = [
    { label: 'No. PO' },
    { label: 'No. PR' },
    { label: 'Nilai' },
    { label: 'Status' },
    { label: 'Tanggal' },
    { label: 'Aksi', class: 'text-right' },
];
</script>

<template>
    <AppLayout>
        <PageHeader
            :title="`Halo, ${user.name.split(' ')[0]}`"
            :subtitle="`Portal vendor ${user.vendor || ''}. Konfirmasi pesanan, perbarui pengiriman, dan kelola profil rekanan.`"
            eyebrow="Ruang kerja vendor"
        >
            <template #actions>
                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        class="rounded-xl px-3.5 py-2 text-xs font-semibold transition"
                        :class="activeTab === 'dashboard' ? 'bg-ink text-ivory' : 'border border-line bg-ivory text-ink hover:bg-peach/40'"
                        @click="activeTab = 'dashboard'"
                    >
                        Transaksi Pengadaan
                    </button>
                    <button
                        type="button"
                        class="rounded-xl px-3.5 py-2 text-xs font-semibold transition"
                        :class="activeTab === 'profile' ? 'bg-ink text-ivory' : 'border border-line bg-ivory text-ink hover:bg-peach/40'"
                        @click="activeTab = 'profile'"
                    >
                        Profil & Legalitas
                    </button>
                    <Btn href="/vendor/purchase-orders">
                        <Icon name="file-text" :size="16" />
                        Daftar PO
                    </Btn>
                </div>
            </template>
        </PageHeader>

        <!-- TAB 1: DASHBOARD TRANSAKSI -->
        <div v-if="activeTab === 'dashboard'">
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
                <StatCard label="Total PO" :value="stats.total" icon="file-text" href="/vendor/purchase-orders" />
                <StatCard label="Perlu Konfirmasi" :value="stats.waiting_confirmation" icon="clock" tone="amber" href="/vendor/purchase-orders?status=menunggu_konfirmasi_vendor" />
                <StatCard label="Dalam Proses" :value="stats.in_delivery" icon="truck" tone="peach" href="/vendor/purchase-orders?status=dalam_pengiriman" />
                <StatCard label="Selesai" :value="stats.completed" icon="check-circle" tone="sage" href="/vendor/purchase-orders?history=1" />
                <StatCard label="Retur Terbuka" :value="stats.open_returns" icon="refresh" tone="red" href="/vendor/returns" />
            </div>

            <SectionCard class="mt-6" title="Purchase order terbaru" subtitle="Pesanan yang ditujukan kepada vendor Anda" :padded="false">
                <template #actions>
                    <Btn href="/vendor/purchase-orders" variant="ghost" size="sm">Lihat semua</Btn>
                </template>

                <EmptyState
                    v-if="!recent.length"
                    title="Belum ada purchase order"
                    message="PO dari staff pengadaan akan muncul di sini setelah diterbitkan."
                    art="truck"
                />

                <DataTable v-else :columns="columns">
                    <tr v-for="po in recent" :key="po.id" class="transition hover:bg-peach/20">
                        <td class="px-4 py-3.5 font-medium whitespace-nowrap text-ink">{{ po.po_number }}</td>
                        <td class="px-4 py-3.5 text-muted">{{ po.pr_number }}</td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ rupiah(po.total_amount) }}</td>
                        <td class="px-4 py-3.5"><StatusBadge :status="po.status" /></td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ po.created_at }}</td>
                        <td class="px-4 py-3.5 text-right">
                            <Link :href="`/vendor/purchase-orders/${po.id}`" class="text-xs font-semibold text-terracotta hover:underline">Detail</Link>
                        </td>
                    </tr>
                </DataTable>
            </SectionCard>
        </div>

        <!-- TAB 2: PROFIL PERUSAHAAN, PIC, DOKUMEN & RIWAYAT -->
        <div v-else-if="activeTab === 'profile'" class="space-y-6">
            <div class="grid gap-6 lg:grid-cols-2">
                <!-- Info Perusahaan -->
                <SectionCard title="Profil Perusahaan" subtitle="Legalitas dan kontak resmi perusahaan">
                    <dl class="space-y-3 text-xs">
                        <div class="flex justify-between border-b border-line/60 pb-2">
                            <dt class="text-muted">Nama Perusahaan</dt>
                            <dd class="font-bold text-ink">{{ registration?.company_name || vendor?.name }}</dd>
                        </div>
                        <div v-if="vendor?.code" class="flex justify-between border-b border-line/60 pb-2">
                            <dt class="text-muted">Kode Rekanan</dt>
                            <dd class="font-mono font-semibold text-ink">{{ vendor.code }}</dd>
                        </div>
                        <div v-if="registration?.business_type" class="flex justify-between border-b border-line/60 pb-2">
                            <dt class="text-muted">Bentuk Badan Usaha</dt>
                            <dd class="font-medium text-ink">{{ registration.business_type }}</dd>
                        </div>
                        <div v-if="registration?.npwp" class="flex justify-between border-b border-line/60 pb-2">
                            <dt class="text-muted">Nomor NPWP</dt>
                            <dd class="font-mono text-ink">{{ registration.npwp }}</dd>
                        </div>
                        <div v-if="registration?.nib" class="flex justify-between border-b border-line/60 pb-2">
                            <dt class="text-muted">Nomor NIB</dt>
                            <dd class="font-mono text-ink">{{ registration.nib }}</dd>
                        </div>
                        <div class="flex justify-between border-b border-line/60 pb-2">
                            <dt class="text-muted">Email Perusahaan</dt>
                            <dd class="text-ink">{{ registration?.company_email || vendor?.email || '—' }}</dd>
                        </div>
                        <div class="flex justify-between border-b border-line/60 pb-2">
                            <dt class="text-muted">Telepon Perusahaan</dt>
                            <dd class="text-ink">{{ registration?.company_phone || vendor?.phone || '—' }}</dd>
                        </div>
                        <div class="pt-1">
                            <dt class="text-muted mb-1">Alamat Kantor</dt>
                            <dd class="text-ink leading-relaxed">{{ registration?.address || vendor?.address || '—' }}</dd>
                        </div>
                    </dl>
                </SectionCard>

                <!-- Info PIC & Akun -->
                <SectionCard title="Informasi PIC & Status Akun" subtitle="Penanggung jawab akun portal vendor">
                    <dl class="space-y-3 text-xs">
                        <div class="flex justify-between border-b border-line/60 pb-2">
                            <dt class="text-muted">Nama PIC</dt>
                            <dd class="font-bold text-ink">{{ registration?.pic_name || user.name }}</dd>
                        </div>
                        <div v-if="registration?.pic_position" class="flex justify-between border-b border-line/60 pb-2">
                            <dt class="text-muted">Jabatan</dt>
                            <dd class="font-medium text-ink">{{ registration.pic_position }}</dd>
                        </div>
                        <div class="flex justify-between border-b border-line/60 pb-2">
                            <dt class="text-muted">Email Login</dt>
                            <dd class="font-semibold text-ink">{{ user.email }}</dd>
                        </div>
                        <div v-if="registration?.pic_phone" class="flex justify-between border-b border-line/60 pb-2">
                            <dt class="text-muted">Nomor WhatsApp / HP</dt>
                            <dd class="text-ink">{{ registration.pic_phone }}</dd>
                        </div>
                        <div class="flex justify-between border-b border-line/60 pb-2">
                            <dt class="text-muted">Status Registrasi</dt>
                            <dd>
                                <StatusBadge :status="registration?.status || 'approved'" :label="registration?.status_label || 'Disetujui'" />
                            </dd>
                        </div>
                        <div v-if="registration?.email_verified_at" class="flex justify-between border-b border-line/60 pb-2">
                            <dt class="text-muted">Email Diverifikasi</dt>
                            <dd class="text-sage-ink font-semibold">{{ registration.email_verified_at }}</dd>
                        </div>
                    </dl>
                </SectionCard>
            </div>

            <!-- Dokumen Perusahaan -->
            <SectionCard v-if="registration?.documents?.length" title="Dokumen Legalitas Terunggah" subtitle="Berkas persyaratan pendaftaran vendor">
                <div class="grid gap-3 sm:grid-cols-2">
                    <div v-for="doc in registration.documents" :key="doc.id" class="flex items-center justify-between rounded-xl border border-line bg-cream/30 p-3.5">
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

            <!-- Riwayat Pemeriksaan -->
            <SectionCard v-if="registration?.histories?.length" title="Riwayat Pemeriksaan Pendaftaran" subtitle="Catatan status dan verifikasi">
                <div class="relative pl-6 space-y-4 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-line">
                    <div v-for="hist in registration.histories" :key="hist.id" class="relative">
                        <span class="absolute -left-6 top-1 flex h-4 w-4 items-center justify-center rounded-full bg-terracotta ring-4 ring-ivory" />
                        <div>
                            <div class="flex items-baseline gap-2">
                                <p class="text-xs font-bold text-ink">{{ hist.action_label }}</p>
                                <span class="text-[11px] text-muted">· {{ hist.created_at }}</span>
                            </div>
                            <p v-if="hist.note" class="mt-1 text-xs text-ink bg-cream/50 rounded-lg p-2 border border-line/60">
                                {{ hist.note }}
                            </p>
                        </div>
                    </div>
                </div>
            </SectionCard>
        </div>
    </AppLayout>
</template>
