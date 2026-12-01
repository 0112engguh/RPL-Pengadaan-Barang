<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import SectionCard from '@/Components/SectionCard.vue';
import DataTable from '@/Components/DataTable.vue';
import Pagination from '@/Components/Pagination.vue';
import SearchInput from '@/Components/SearchInput.vue';
import Btn from '@/Components/Btn.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import EmptyState from '@/Components/EmptyState.vue';
import Icon from '@/Components/Icon.vue';
import { useFilters } from '@/lib/filters';

const props = defineProps({
    goodsReceipts: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
});

const { filters, apply, reset } = useFilters({ q: props.filters.q || '' });

const columns = [
    { label: 'No. GR' },
    { label: 'No. PO' },
    { label: 'Vendor' },
    { label: 'Tanggal Terima' },
    { label: 'Penerima' },
    { label: 'Status' },
    { label: 'Aksi', class: 'text-right' },
];
</script>

<template>
    <AppLayout>
        <PageHeader
            title="Penerimaan Barang"
            subtitle="Berita acara penerimaan dan hasil pemeriksaan barang dari vendor."
            eyebrow="Staff pengadaan"
        >
            <template #actions>
                <Btn href="/procurement/purchase-orders?status=dalam_pengiriman">
                    <Icon name="package" :size="16" />
                    Catat Penerimaan
                </Btn>
            </template>
        </PageHeader>

        <SectionCard :padded="false">
            <form class="flex flex-col gap-3 border-b border-line/80 p-4 sm:flex-row sm:items-center" @submit.prevent="apply('/procurement/goods-receipts')">
                <div class="sm:max-w-sm sm:flex-1">
                    <SearchInput v-model="filters.q" placeholder="Cari nomor GR atau PO…" @search="apply('/procurement/goods-receipts')" />
                </div>
                <div class="flex gap-2">
                    <Btn type="submit" variant="secondary">Terapkan</Btn>
                    <Btn type="button" variant="ghost" @click="reset('/procurement/goods-receipts')">Reset</Btn>
                </div>
            </form>

            <EmptyState
                v-if="!goodsReceipts.data.length"
                title="Belum ada penerimaan"
                message="Penerimaan dicatat saat barang tiba. Buka PO yang sedang dikirim untuk memulai."
                art="truck"
            >
                <Btn href="/procurement/purchase-orders" size="sm">Lihat purchase order</Btn>
            </EmptyState>

            <template v-else>
                <DataTable :columns="columns">
                    <tr v-for="gr in goodsReceipts.data" :key="gr.id" class="transition hover:bg-peach/20">
                        <td class="px-4 py-3.5 font-medium whitespace-nowrap text-ink">{{ gr.gr_number }}</td>
                        <td class="px-4 py-3.5 text-muted">{{ gr.purchase_order?.po_number }}</td>
                        <td class="px-4 py-3.5 text-ink">{{ gr.purchase_order?.vendor?.name }}</td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ gr.received_date?.slice(0, 10) }}</td>
                        <td class="px-4 py-3.5 text-muted">{{ gr.receiver?.name || '—' }}</td>
                        <td class="px-4 py-3.5"><StatusBadge :status="gr.status" /></td>
                        <td class="px-4 py-3.5 text-right">
                            <Link :href="`/procurement/goods-receipts/${gr.id}`" class="text-xs font-semibold text-terracotta hover:underline">Detail</Link>
                        </td>
                    </tr>
                </DataTable>
                <Pagination :paginator="goodsReceipts" />
            </template>
        </SectionCard>
    </AppLayout>
</template>
