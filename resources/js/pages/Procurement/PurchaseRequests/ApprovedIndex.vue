<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import SectionCard from '@/Components/SectionCard.vue';
import DataTable from '@/Components/DataTable.vue';
import Pagination from '@/Components/Pagination.vue';
import SearchInput from '@/Components/SearchInput.vue';
import Btn from '@/Components/Btn.vue';
import EmptyState from '@/Components/EmptyState.vue';
import { useFilters } from '@/lib/filters';

const props = defineProps({
    purchaseRequests: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
});

const { filters, apply, reset } = useFilters({ q: props.filters.q || '' });

const columns = [
    { label: 'No. PR' },
    { label: 'Pemohon' },
    { label: 'Unit Kerja' },
    { label: 'Barang' },
    { label: 'Disetujui' },
    { label: 'Aksi', class: 'text-right' },
];
</script>

<template>
    <AppLayout>
        <PageHeader
            title="PR Siap Diproses"
            subtitle="Pengajuan yang telah disetujui dan belum memiliki purchase order."
            eyebrow="Staff pengadaan"
        >
            <template #actions>
                <Btn href="/procurement/purchase-orders" variant="secondary">Daftar PO</Btn>
            </template>
        </PageHeader>

        <SectionCard :padded="false">
            <form class="flex flex-col gap-3 border-b border-line/80 p-4 sm:flex-row sm:items-center" @submit.prevent="apply('/procurement/purchase-requests')">
                <div class="sm:max-w-sm sm:flex-1">
                    <SearchInput v-model="filters.q" placeholder="Cari nomor PR…" @search="apply('/procurement/purchase-requests')" />
                </div>
                <div class="flex gap-2">
                    <Btn type="submit" variant="secondary">Terapkan</Btn>
                    <Btn type="button" variant="ghost" @click="reset('/procurement/purchase-requests')">Reset</Btn>
                </div>
            </form>

            <EmptyState
                v-if="!purchaseRequests.data.length"
                title="Tidak ada PR yang menunggu"
                message="Semua PR yang disetujui sudah diproses menjadi PO."
                art="success"
            />

            <template v-else>
                <DataTable :columns="columns">
                    <tr v-for="pr in purchaseRequests.data" :key="pr.id" class="transition hover:bg-peach/20">
                        <td class="px-4 py-3.5 font-medium whitespace-nowrap text-ink">{{ pr.pr_number }}</td>
                        <td class="px-4 py-3.5 text-ink">{{ pr.requester?.name }}</td>
                        <td class="px-4 py-3.5 text-muted">{{ pr.work_unit?.name }}</td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ pr.items_count }} barang</td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ pr.approved_at?.slice(0, 11) || '—' }}</td>
                        <td class="px-4 py-3.5 text-right">
                            <Link :href="`/procurement/purchase-requests/${pr.id}`" class="inline-flex items-center gap-1 rounded-lg border border-ink bg-ink px-3 py-1.5 text-xs font-medium text-ivory transition hover:bg-ink/90">
                                Buat PO
                            </Link>
                        </td>
                    </tr>
                </DataTable>
                <Pagination :paginator="purchaseRequests" />
            </template>
        </SectionCard>
    </AppLayout>
</template>
