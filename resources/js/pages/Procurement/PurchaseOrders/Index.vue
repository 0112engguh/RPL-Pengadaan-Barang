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
import Icon from '@/Components/Icon.vue';
import { rupiah } from '@/lib/status';
import { useFilters } from '@/lib/filters';

const props = defineProps({
    purchaseOrders: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
    statuses: { type: Object, default: () => ({}) },
});

const { filters, apply, reset } = useFilters({ q: props.filters.q || '', status: props.filters.status || '' });
const statusOptions = computed(() => Object.entries(props.statuses).map(([value, label]) => ({ value, label })));

const columns = [
    { label: 'No. PO' },
    { label: 'No. PR' },
    { label: 'Vendor' },
    { label: 'Nilai' },
    { label: 'Status' },
    { label: 'Dibuat' },
    { label: 'Aksi', class: 'text-right' },
];
</script>

<template>
    <AppLayout>
        <PageHeader
            title="Purchase Order"
            subtitle="Semua pesanan yang diterbitkan ke vendor beserta progresnya."
            eyebrow="Staff pengadaan"
        >
            <template #actions>
                <Btn href="/procurement/purchase-requests" variant="secondary">
                    <Icon name="clipboard" :size="16" />
                    PR siap diproses
                </Btn>
            </template>
        </PageHeader>

        <SectionCard :padded="false">
            <form class="flex flex-col gap-3 border-b border-line/80 p-4 sm:flex-row sm:items-center" @submit.prevent="apply('/procurement/purchase-orders')">
                <div class="sm:max-w-xs sm:flex-1">
                    <SearchInput v-model="filters.q" placeholder="Cari PO, PR, atau vendor…" @search="apply('/procurement/purchase-orders')" />
                </div>
                <div class="sm:w-60">
                    <SelectInput v-model="filters.status" :options="statusOptions" placeholder="Semua status" />
                </div>
                <div class="flex gap-2">
                    <Btn type="submit" variant="secondary">Terapkan</Btn>
                    <Btn type="button" variant="ghost" @click="reset('/procurement/purchase-orders')">Reset</Btn>
                </div>
            </form>

            <EmptyState
                v-if="!purchaseOrders.data.length"
                title="Belum ada purchase order"
                message="PO dibuat dari PR yang telah disetujui. Mulai dari daftar PR siap diproses."
                art="docs"
            >
                <Btn href="/procurement/purchase-requests" size="sm">Lihat PR disetujui</Btn>
            </EmptyState>

            <template v-else>
                <DataTable :columns="columns">
                    <tr v-for="po in purchaseOrders.data" :key="po.id" class="transition hover:bg-peach/20">
                        <td class="px-4 py-3.5 font-medium whitespace-nowrap text-ink">{{ po.po_number }}</td>
                        <td class="px-4 py-3.5 text-muted">{{ po.purchase_request?.pr_number }}</td>
                        <td class="px-4 py-3.5 text-ink">{{ po.vendor?.name }}</td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ rupiah(po.total_amount) }}</td>
                        <td class="px-4 py-3.5"><StatusBadge :status="po.status" /></td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ po.created_at?.slice(0, 10) }}</td>
                        <td class="px-4 py-3.5 text-right">
                            <Link :href="`/procurement/purchase-orders/${po.id}`" class="text-xs font-semibold text-terracotta hover:underline">Detail</Link>
                        </td>
                    </tr>
                </DataTable>
                <Pagination :paginator="purchaseOrders" />
            </template>
        </SectionCard>
    </AppLayout>
</template>
