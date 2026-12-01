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
    pending: { type: Array, default: () => [] },
    recent: { type: Array, default: () => [] },
});

const user = computed(() => usePage().props.auth.user);

const pendingColumns = [
    { label: 'No. PR' },
    { label: 'Pemohon' },
    { label: 'Unit Kerja' },
    { label: 'Barang' },
    { label: 'Diajukan' },
    { label: 'Aksi', class: 'text-right' },
];

const recentColumns = [
    { label: 'No. PR' },
    { label: 'Pemohon' },
    { label: 'Status' },
    { label: 'Tanggal' },
    { label: 'Aksi', class: 'text-right' },
];
</script>

<template>
    <AppLayout>
        <PageHeader
            title="Pusat Persetujuan"
            subtitle="Tinjau pengajuan yang masuk, beri keputusan, dan pantau riwayat persetujuan."
            eyebrow="Ruang kerja approver"
        >
            <template #actions>
                <Btn href="/approver/history" variant="secondary">
                    <Icon name="clock" :size="16" />
                    Riwayat keputusan
                </Btn>
            </template>
        </PageHeader>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <StatCard label="Menunggu" :value="stats.pending" icon="clock" tone="amber" href="/approver/purchase-requests" />
            <StatCard label="Disetujui" :value="stats.approved" icon="check-circle" tone="sage" href="/approver/history?status=disetujui" />
            <StatCard label="Ditolak" :value="stats.rejected" icon="alert-triangle" tone="red" href="/approver/history?status=ditolak" />
            <StatCard label="Total Diputuskan" :value="stats.total" icon="clipboard" href="/approver/history" />
        </div>

        <SectionCard class="mt-6" title="Menunggu keputusan Anda" subtitle="Diurutkan dari pengajuan paling lama" :padded="false">
            <template #actions>
                <Btn href="/approver/purchase-requests" variant="ghost" size="sm">Lihat semua</Btn>
            </template>

            <EmptyState
                v-if="!pending.length"
                title="Tidak ada pengajuan menunggu"
                message="Semua pengajuan sudah diputuskan. Pengajuan baru akan muncul di sini."
                art="success"
                compact
            />

            <template v-else>
                <DataTable :columns="pendingColumns">
                    <tr v-for="pr in pending" :key="pr.id" class="transition hover:bg-peach/20">
                        <td class="px-4 py-3.5 font-medium whitespace-nowrap text-ink">{{ pr.pr_number }}</td>
                        <td class="px-4 py-3.5 text-ink">{{ pr.requester }}</td>
                        <td class="px-4 py-3.5 text-muted">{{ pr.work_unit }}</td>
                        <td class="px-4 py-3.5 text-muted">{{ pr.items_count }} barang</td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ pr.created_at }}</td>
                        <td class="px-4 py-3.5 text-right">
                            <Link :href="`/approver/purchase-requests/${pr.id}`" class="text-xs font-semibold text-terracotta hover:underline">Tinjau</Link>
                        </td>
                    </tr>
                </DataTable>
            </template>
        </SectionCard>

        <SectionCard class="mt-6" title="Keputusan terakhir" subtitle="Pengajuan yang sudah Anda setujui atau tolak" :padded="false">
            <EmptyState v-if="!recent.length" title="Belum ada keputusan" message="Keputusan persetujuan akan tercatat di sini." art="docs" compact />
            <DataTable v-else :columns="recentColumns">
                <tr v-for="pr in recent" :key="pr.id" class="transition hover:bg-peach/20">
                    <td class="px-4 py-3.5 font-medium whitespace-nowrap text-ink">{{ pr.pr_number }}</td>
                    <td class="px-4 py-3.5 text-ink">{{ pr.requester }}</td>
                    <td class="px-4 py-3.5"><StatusBadge :status="pr.status" /></td>
                    <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ pr.created_at }}</td>
                    <td class="px-4 py-3.5 text-right">
                        <Link :href="`/approver/purchase-requests/${pr.id}`" class="text-xs font-semibold text-terracotta hover:underline">Detail</Link>
                    </td>
                </tr>
            </DataTable>
        </SectionCard>
    </AppLayout>
</template>
