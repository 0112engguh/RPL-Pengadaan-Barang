<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import SectionCard from '@/Components/SectionCard.vue';
import DataTable from '@/Components/DataTable.vue';
import Pagination from '@/Components/Pagination.vue';
import SearchInput from '@/Components/SearchInput.vue';
import SelectInput from '@/Components/SelectInput.vue';
import Btn from '@/Components/Btn.vue';
import Icon from '@/Components/Icon.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import EmptyState from '@/Components/EmptyState.vue';
import { useFilters } from '@/lib/filters';

const props = defineProps({
    purchaseRequests: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
    statuses: { type: Object, default: () => ({}) },
});

const page = usePage();
const isHistory = computed(() => page.url.split('?')[0] === '/staff/history');
const url = computed(() => (isHistory.value ? '/staff/history' : '/staff/purchase-requests'));
const { filters, apply, reset } = useFilters({ q: props.filters.q || '', status: props.filters.status || '' });

const statusOptions = computed(() => Object.entries(props.statuses).map(([value, label]) => ({ value, label })));

const columns = [
    { label: 'No. PR' },
    { label: 'Alasan Pengadaan' },
    { label: 'Barang' },
    { label: 'Status' },
    { label: 'Diajukan' },
    { label: 'Aksi', class: 'text-right' },
];
</script>

<template>
    <AppLayout>
        <PageHeader
            :title="isHistory ? 'Riwayat Pengajuan' : 'Purchase Request Saya'"
            :subtitle="isHistory
                ? 'Pengajuan yang telah diputuskan dan sedang diproses lebih lanjut.'
                : 'Kelola semua permohonan pengadaan barang yang Anda ajukan.'"
            eyebrow="Unit kerja"
        >
            <template #actions>
                <Btn href="/staff/purchase-requests/create">
                    <Icon name="plus" :size="16" />
                    Ajukan PR Baru
                </Btn>
            </template>
        </PageHeader>

        <SectionCard :padded="false">
            <form class="flex flex-col gap-3 border-b border-line/80 p-4 sm:flex-row sm:items-center" @submit.prevent="apply(url)">
                <div class="sm:max-w-xs sm:flex-1">
                    <SearchInput v-model="filters.q" placeholder="Cari nomor PR atau alasan…" @search="apply(url)" />
                </div>
                <div class="sm:w-56">
                    <SelectInput v-model="filters.status" :options="statusOptions" placeholder="Semua status" />
                </div>
                <div class="flex gap-2">
                    <Btn type="submit" variant="secondary" size="md">Terapkan</Btn>
                    <Btn type="button" variant="ghost" size="md" @click="reset(url)">Reset</Btn>
                </div>
            </form>

            <EmptyState
                v-if="!purchaseRequests.data.length"
                :title="filters.q || filters.status ? 'Tidak ada hasil' : 'Belum ada pengajuan'"
                :message="filters.q || filters.status
                    ? 'Coba ubah kata kunci atau status filter.'
                    : 'Buat purchase request pertama Anda untuk memulai proses pengadaan.'"
                art="docs"
            >
                <Btn v-if="!filters.q && !filters.status" href="/staff/purchase-requests/create" size="sm">Buat pengajuan</Btn>
            </EmptyState>

            <template v-else>
                <DataTable :columns="columns">
                    <tr v-for="pr in purchaseRequests.data" :key="pr.id" class="transition hover:bg-peach/20">
                        <td class="px-4 py-3.5 font-medium whitespace-nowrap text-ink">{{ pr.pr_number }}</td>
                        <td class="max-w-[22rem] truncate px-4 py-3.5 text-muted">{{ pr.reason }}</td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ pr.items_count }} barang</td>
                        <td class="px-4 py-3.5"><StatusBadge :status="pr.status" /></td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ pr.created_at?.slice(0, 11) }}</td>
                        <td class="px-4 py-3.5 text-right">
                            <Link :href="`/staff/purchase-requests/${pr.id}`" class="text-xs font-semibold text-terracotta hover:underline">Detail</Link>
                        </td>
                    </tr>
                </DataTable>
                <Pagination :paginator="purchaseRequests" />
            </template>
        </SectionCard>
    </AppLayout>
</template>
