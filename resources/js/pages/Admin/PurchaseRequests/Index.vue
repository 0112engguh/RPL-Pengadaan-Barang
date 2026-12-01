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
    { label: 'PO' },
    { label: 'Tanggal' },
];
</script>

<template>
    <AppLayout>
        <PageHeader
            title="Semua Purchase Request"
            subtitle="Pantau seluruh pengajuan dari semua unit kerja."
            eyebrow="Super admin"
        >
            <template #actions>
                <Btn href="/admin/reports" variant="secondary">Laporan</Btn>
            </template>
        </PageHeader>

        <SectionCard :padded="false">
            <form class="flex flex-col gap-3 border-b border-line/80 p-4 sm:flex-row sm:items-center" @submit.prevent="apply('/admin/purchase-requests')">
                <div class="sm:max-w-xs sm:flex-1">
                    <SearchInput v-model="filters.q" placeholder="Cari nomor PR atau pemohon…" @search="apply('/admin/purchase-requests')" />
                </div>
                <div class="sm:w-60">
                    <SelectInput v-model="filters.status" :options="statusOptions" placeholder="Semua status" />
                </div>
                <div class="flex gap-2">
                    <Btn type="submit" variant="secondary">Terapkan</Btn>
                    <Btn type="button" variant="ghost" @click="reset('/admin/purchase-requests')">Reset</Btn>
                </div>
            </form>

            <EmptyState v-if="!purchaseRequests.data.length" title="Tidak ada data" message="Belum ada purchase request yang cocok dengan filter." art="docs" />

            <template v-else>
                <DataTable :columns="columns">
                    <tr v-for="pr in purchaseRequests.data" :key="pr.id" class="transition hover:bg-peach/20">
                        <td class="px-4 py-3.5 font-medium whitespace-nowrap text-ink">{{ pr.pr_number }}</td>
                        <td class="px-4 py-3.5 text-ink">{{ pr.requester?.name }}</td>
                        <td class="px-4 py-3.5 text-muted">{{ pr.work_unit?.name }}</td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ pr.items_count }} barang</td>
                        <td class="px-4 py-3.5"><StatusBadge :status="pr.status" /></td>
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            <Link v-if="pr.purchase_order" :href="`/procurement/purchase-orders/${pr.purchase_order.id}`" class="text-xs font-semibold text-terracotta hover:underline">
                                {{ pr.purchase_order.po_number }}
                            </Link>
                            <span v-else class="text-muted">—</span>
                        </td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ pr.created_at?.slice(0, 10) }}</td>
                    </tr>
                </DataTable>
                <Pagination :paginator="purchaseRequests" />
            </template>
        </SectionCard>
    </AppLayout>
</template>
