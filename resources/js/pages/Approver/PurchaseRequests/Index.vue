<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import SectionCard from '@/Components/SectionCard.vue';
import StatCard from '@/Components/StatCard.vue';
import DataTable from '@/Components/DataTable.vue';
import Pagination from '@/Components/Pagination.vue';
import SearchInput from '@/Components/SearchInput.vue';
import Btn from '@/Components/Btn.vue';
import EmptyState from '@/Components/EmptyState.vue';
import { useFilters } from '@/lib/filters';

const props = defineProps({
    purchaseRequests: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
    counts: { type: Object, default: () => ({}) },
});

const { filters, apply, reset } = useFilters({ q: props.filters.q || '' });

const columns = [
    { label: 'No. PR' },
    { label: 'Pemohon' },
    { label: 'Unit Kerja' },
    { label: 'Barang' },
    { label: 'Diajukan' },
    { label: 'Aksi', class: 'text-right' },
];
</script>

<template>
    <AppLayout>
        <PageHeader
            title="Menunggu Persetujuan"
            subtitle="Pengajuan yang membutuhkan keputusan Anda, diurutkan dari yang paling lama."
            eyebrow="Approver"
        >
            <template #actions>
                <Btn href="/approver/history" variant="secondary">Riwayat keputusan</Btn>
            </template>
        </PageHeader>

        <div class="mb-6 grid gap-4 sm:grid-cols-3">
            <StatCard label="Menunggu" :value="counts.pending" icon="clock" tone="amber" />
            <StatCard label="Disetujui" :value="counts.approved" icon="check-circle" tone="sage" href="/approver/history?status=disetujui" />
            <StatCard label="Ditolak" :value="counts.rejected" icon="alert-triangle" tone="red" href="/approver/history?status=ditolak" />
        </div>

        <SectionCard :padded="false">
            <form class="flex flex-col gap-3 border-b border-line/80 p-4 sm:flex-row sm:items-center" @submit.prevent="apply('/approver/purchase-requests')">
                <div class="sm:max-w-sm sm:flex-1">
                    <SearchInput v-model="filters.q" placeholder="Cari nomor PR atau nama pemohon…" @search="apply('/approver/purchase-requests')" />
                </div>
                <div class="flex gap-2">
                    <Btn type="submit" variant="secondary">Terapkan</Btn>
                    <Btn type="button" variant="ghost" @click="reset('/approver/purchase-requests')">Reset</Btn>
                </div>
            </form>

            <EmptyState
                v-if="!purchaseRequests.data.length"
                title="Tidak ada pengajuan menunggu"
                message="Semua pengajuan sudah diputuskan. Pengajuan baru akan muncul otomatis di sini."
                art="success"
            />

            <template v-else>
                <DataTable :columns="columns">
                    <tr v-for="pr in purchaseRequests.data" :key="pr.id" class="transition hover:bg-peach/20">
                        <td class="px-4 py-3.5 font-medium whitespace-nowrap text-ink">{{ pr.pr_number }}</td>
                        <td class="px-4 py-3.5 text-ink">{{ pr.requester?.name }}</td>
                        <td class="px-4 py-3.5 text-muted">{{ pr.work_unit?.name }}</td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ pr.items_count }} barang</td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ pr.created_at?.slice(0, 11) }}</td>
                        <td class="px-4 py-3.5 text-right">
                            <Link :href="`/approver/purchase-requests/${pr.id}`" class="inline-flex items-center gap-1 rounded-lg border border-ink bg-ink px-3 py-1.5 text-xs font-medium text-ivory transition hover:bg-ink/90">
                                Tinjau
                            </Link>
                        </td>
                    </tr>
                </DataTable>
                <Pagination :paginator="purchaseRequests" />
            </template>
        </SectionCard>
    </AppLayout>
</template>
