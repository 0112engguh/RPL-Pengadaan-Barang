<script setup>
import { computed } from 'vue';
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

defineProps({
    stats: { type: Object, required: true },
    recent: { type: Array, default: () => [] },
});

const user = computed(() => usePage().props.auth.user);
const greeting = computed(() => {
    const hour = new Date().getHours();
    if (hour < 11) return 'Selamat pagi';
    if (hour < 15) return 'Selamat siang';
    if (hour < 18) return 'Selamat sore';
    return 'Selamat malam';
});

const columns = [
    { label: 'No. PR' },
    { label: 'Alasan' },
    { label: 'Status' },
    { label: 'Tanggal' },
    { label: 'Aksi', class: 'text-right' },
];
</script>

<template>
    <AppLayout>
        <PageHeader
            :title="`${greeting}, ${user.name.split(' ')[0]}`"
            subtitle="Pantau pengajuan pengadaan Anda dan lanjutkan proses yang masih berjalan."
            eyebrow="Ruang kerja unit kerja"
        >
            <template #actions>
                <Btn href="/staff/purchase-requests/create">
                    <Icon name="plus" :size="16" />
                    Ajukan PR Baru
                </Btn>
            </template>
        </PageHeader>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
            <StatCard label="Total Pengajuan" :value="stats.total" icon="file-text" href="/staff/purchase-requests" />
            <StatCard label="Draft" :value="stats.draft" icon="edit" tone="cream" :href="'/staff/purchase-requests?status=draft'" />
            <StatCard label="Menunggu" :value="stats.pending" icon="clock" tone="amber" :href="'/staff/purchase-requests?status=menunggu_persetujuan'" />
            <StatCard label="Disetujui" :value="stats.approved" icon="check-circle" tone="sage" :href="'/staff/history?status=disetujui'" />
            <StatCard label="Ditolak" :value="stats.rejected" icon="alert-triangle" tone="red" :href="'/staff/history?status=ditolak'" />
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-[1.6fr_1fr]">
            <SectionCard title="Pengajuan terbaru" subtitle="Enam pengajuan terakhir yang Anda buat" :padded="false">
                <template #actions>
                    <Btn href="/staff/purchase-requests" variant="ghost" size="sm">Lihat semua</Btn>
                </template>

                <EmptyState
                    v-if="!recent.length"
                    title="Belum ada pengajuan"
                    message="Mulai dengan membuat purchase request pertama Anda. Isi alasan dan barang yang dibutuhkan."
                    art="docs"
                >
                    <Btn href="/staff/purchase-requests/create" size="sm">
                        <Icon name="plus" :size="15" />
                        Buat pengajuan
                    </Btn>
                </EmptyState>

                <template v-else>
                    <DataTable :columns="columns">
                        <tr v-for="pr in recent" :key="pr.id" class="transition hover:bg-peach/20">
                            <td class="px-4 py-3.5 font-medium whitespace-nowrap text-ink">{{ pr.pr_number }}</td>
                            <td class="max-w-[18rem] truncate px-4 py-3.5 text-muted">{{ pr.reason }}</td>
                            <td class="px-4 py-3.5"><StatusBadge :status="pr.status" /></td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ pr.created_at }}</td>
                            <td class="px-4 py-3.5 text-right">
                                <Link :href="`/staff/purchase-requests/${pr.id}`" class="text-xs font-semibold text-terracotta hover:underline">Detail</Link>
                            </td>
                        </tr>
                    </DataTable>
                </template>
            </SectionCard>

            <SectionCard title="Alur pengadaan" subtitle="Tahapan yang dilalui setiap pengajuan" tone="peach">
                <ol class="space-y-4">
                    <li v-for="(step, index) in [
                        { title: 'Ajukan PR', text: 'Unit kerja mengisi kebutuhan barang.' },
                        { title: 'Persetujuan', text: 'Manajer meninjau dan memutuskan.' },
                        { title: 'Penerbitan PO', text: 'Pengadaan memilih vendor dan harga.' },
                        { title: 'Konfirmasi vendor', text: 'Vendor menyanggupi dan mengirim.' },
                        { title: 'Penerimaan & retur', text: 'Barang diperiksa, retur bila perlu.' },
                    ]" :key="step.title" class="flex gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full border border-ink/15 bg-ivory text-[11px] font-semibold text-ink">
                            {{ index + 1 }}
                        </span>
                        <div>
                            <p class="text-sm font-medium text-ink">{{ step.title }}</p>
                            <p class="text-xs leading-relaxed text-muted">{{ step.text }}</p>
                        </div>
                    </li>
                </ol>
            </SectionCard>
        </div>
    </AppLayout>
</template>
