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
    returns: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
    statuses: { type: Object, default: () => ({}) },
    mode: { type: String, default: 'procurement' },
});

const isVendor = computed(() => props.mode === 'vendor');
const base = computed(() => (isVendor.value ? '/vendor/returns' : '/procurement/returns'));
const { filters, apply, reset } = useFilters({ q: props.filters.q || '', status: props.filters.status || '' });
const statusOptions = computed(() => Object.entries(props.statuses).map(([value, label]) => ({ value, label })));

const columns = [
    { label: 'No. Retur' },
    { label: 'No. PO' },
    { label: 'Vendor' },
    { label: 'Alasan' },
    { label: 'Status' },
    { label: 'Diminta' },
    { label: 'Aksi', class: 'text-right' },
];
</script>

<template>
    <AppLayout>
        <PageHeader
            :title="isVendor ? 'Retur & Pengiriman Ulang' : 'Retur Barang'"
            :subtitle="isVendor
                ? 'Permintaan retur dari pengadaan yang perlu Anda konfirmasi atau kirim ulang.'
                : 'Kelola barang rusak atau tidak sesuai dan pantau penggantinya.'"
            :eyebrow="isVendor ? 'Vendor' : 'Staff pengadaan'"
        >
            <template #actions>
                <Btn v-if="!isVendor" href="/procurement/purchase-orders" variant="secondary">Pilih PO untuk retur</Btn>
            </template>
        </PageHeader>

        <SectionCard :padded="false">
            <form class="flex flex-col gap-3 border-b border-line/80 p-4 sm:flex-row sm:items-center" @submit.prevent="apply(base)">
                <div class="sm:max-w-xs sm:flex-1">
                    <SearchInput v-model="filters.q" placeholder="Cari nomor retur atau PO…" @search="apply(base)" />
                </div>
                <div class="sm:w-56">
                    <SelectInput v-model="filters.status" :options="statusOptions" placeholder="Semua status" />
                </div>
                <div class="flex gap-2">
                    <Btn type="submit" variant="secondary">Terapkan</Btn>
                    <Btn type="button" variant="ghost" @click="reset(base)">Reset</Btn>
                </div>
            </form>

            <EmptyState
                v-if="!returns.data.length"
                :title="isVendor ? 'Tidak ada retur' : 'Belum ada retur'"
                :message="isVendor
                    ? 'Permintaan retur dari pengadaan akan muncul di sini.'
                    : 'Retur dapat dibuat dari purchase order yang masih berjalan.'"
                art="empty"
            />

            <template v-else>
                <DataTable :columns="columns">
                    <tr v-for="ret in returns.data" :key="ret.id" class="transition hover:bg-peach/20">
                        <td class="px-4 py-3.5 font-medium whitespace-nowrap text-ink">{{ ret.return_number }}</td>
                        <td class="px-4 py-3.5 text-muted">{{ ret.purchase_order?.po_number }}</td>
                        <td class="px-4 py-3.5 text-ink">{{ ret.vendor?.name }}</td>
                        <td class="max-w-[18rem] truncate px-4 py-3.5 text-muted">{{ ret.reason }}</td>
                        <td class="px-4 py-3.5"><StatusBadge :status="ret.status" /></td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ ret.created_at?.slice(0, 10) }}</td>
                        <td class="px-4 py-3.5 text-right">
                            <Link :href="`${base}/${ret.id}`" class="text-xs font-semibold text-terracotta hover:underline">Detail</Link>
                        </td>
                    </tr>
                </DataTable>
                <Pagination :paginator="returns" />
            </template>
        </SectionCard>
    </AppLayout>
</template>
