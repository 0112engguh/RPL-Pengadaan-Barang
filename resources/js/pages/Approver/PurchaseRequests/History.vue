<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import SectionCard from '@/Components/SectionCard.vue';
import DataTable from '@/Components/DataTable.vue';
import Pagination from '@/Components/Pagination.vue';
import SearchInput from '@/Components/SearchInput.vue';
import SelectInput from '@/Components/SelectInput.vue';
import Btn from '@/Components/Btn.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import EmptyState from '@/Components/EmptyState.vue';
import { useFilters } from '@/lib/filters';

const props = defineProps({
    purchaseRequests: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
    statuses: { type: Object, default: () => ({}) },
});

const { filters, apply, reset } = useFilters({ q: props.filters.q || '', status: props.filters.status || '' });
const statusOptions = computed(() => Object.entries(props.statuses).map(([value, label]) => ({ value, label })));

const columns = [
    { label: 'No. PR' },
    { label: 'Pemohon' },
    { label: 'Unit Kerja' },
    { label: 'Barang' },
    { label: 'Status' },
    { label: 'Diputuskan' },
    { label: 'Aksi', class: 'text-right' },
];
</script>

<template>
    <AppLayout>
        <PageHeader
            title="Riwayat Keputusan"
            subtitle="Seluruh pengajuan yang telah Anda setujui atau tolak, termasuk yang sudah berjalan."
            eyebrow="Approver"
        >
            <template #actions>
                <Btn href="/approver/purchase-requests" variant="secondary">Kembali ke antrean</Btn>
            </template>
        </PageHeader>

        <SectionCard :padded="false">
            <form class="flex flex-col gap-3 border-b border-line/80 p-4 sm:flex-row sm:items-center" @submit.prevent="apply('/approver/history')">
                <div class="sm:max-w-xs sm:flex-1">
                    <SearchInput v-model="filters.q" placeholder="Cari nomor PR…" @search="apply('/approver/history')" />
                </div>
                <div class="sm:w-56">
                    <SelectInput v-model="filters.status" :options="statusOptions" placeholder="Semua status" />
                </div>
                <div class="flex gap-2">
                    <Btn type="submit" variant="secondary">Terapkan</Btn>
                    <Btn type="button" variant="ghost" @click="reset('/approver/history')">Reset</Btn>
                </div>
            </form>

            <EmptyState
                v-if="!purchaseRequests.data.length"
                title="Belum ada riwayat"
                message="Keputusan persetujuan yang Anda ambil akan tercatat di sini."
                art="docs"
            />

            <template v-else>
                <DataTable :columns="columns">
                    <tr v-for="pr in purchaseRequests.data" :key="pr.id" class="transition hover:bg-peach/20">
                        <td class="px-4 py-3.5 font-medium whitespace-nowrap text-ink">{{ pr.pr_number }}</td>
                        <td class="px-4 py-3.5 text-ink">{{ pr.requester?.name }}</td>
                        <td class="px-4 py-3.5 text-muted">{{ pr.work_unit?.name }}</td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ pr.items_count }} barang</td>
                        <td class="px-4 py-3.5"><StatusBadge :status="pr.status" /></td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ pr.approved_at?.slice(0, 11) || '—' }}</td>
                        <td class="px-4 py-3.5 text-right">
                            <Link :href="`/approver/purchase-requests/${pr.id}`" class="text-xs font-semibold text-terracotta hover:underline">Detail</Link>
                        </td>
                    </tr>
                </DataTable>
                <Pagination :paginator="purchaseRequests" />
            </template>
        </SectionCard>
    </AppLayout>
</template>
