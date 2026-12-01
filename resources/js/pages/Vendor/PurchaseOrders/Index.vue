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
import { rupiah } from '@/lib/status';
import { useFilters } from '@/lib/filters';

const props = defineProps({
    purchaseOrders: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
    statuses: { type: Object, default: () => ({}) },
    mode: { type: String, default: 'active' },
});

const isHistory = computed(() => props.mode === 'history');
const base = '/vendor/purchase-orders';
const { filters, apply, reset } = useFilters({ q: props.filters.q || '', status: props.filters.status || '' });
const statusOptions = computed(() => Object.entries(props.statuses).map(([value, label]) => ({ value, label })));

const columns = [
    { label: 'No. PO' },
    { label: 'No. PR' },
    { label: 'Nilai' },
    { label: 'Status' },
    { label: 'Tanggal' },
    { label: 'Aksi', class: 'text-right' },
];
</script>

<template>
    <AppLayout>
        <PageHeader
            :title="isHistory ? 'Riwayat Purchase Order' : 'Purchase Order Saya'"
            :subtitle="isHistory
                ? 'PO yang telah selesai atau dibatalkan.'
                : 'Pesanan aktif yang ditujukan kepada vendor Anda.'"
            eyebrow="Vendor"
        />

        <div class="mb-5 inline-flex rounded-xl border border-line bg-ivory p-1">
            <Link :href="base" class="rounded-lg px-3.5 py-2 text-xs font-medium transition" :class="!isHistory ? 'bg-ink text-ivory' : 'text-muted hover:text-ink'">
                Aktif
            </Link>
            <Link :href="`${base}?history=1`" class="rounded-lg px-3.5 py-2 text-xs font-medium transition" :class="isHistory ? 'bg-ink text-ivory' : 'text-muted hover:text-ink'">
                Riwayat
            </Link>
        </div>

        <SectionCard :padded="false">
            <form class="flex flex-col gap-3 border-b border-line/80 p-4 sm:flex-row sm:items-center" @submit.prevent="apply(isHistory ? `${base}?history=1` : base)">
                <div class="sm:max-w-xs sm:flex-1">
                    <SearchInput v-model="filters.q" placeholder="Cari nomor PO atau PR…" @search="apply(isHistory ? `${base}?history=1` : base)" />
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
                v-if="!purchaseOrders.data.length"
                :title="isHistory ? 'Belum ada riwayat' : 'Belum ada PO aktif'"
                :message="isHistory
                    ? 'PO yang selesai akan tercatat di sini.'
                    : 'Purchase order baru dari staff pengadaan akan muncul di sini.'"
                art="truck"
            />

            <template v-else>
                <DataTable :columns="columns">
                    <tr v-for="po in purchaseOrders.data" :key="po.id" class="transition hover:bg-peach/20">
                        <td class="px-4 py-3.5 font-medium whitespace-nowrap text-ink">{{ po.po_number }}</td>
                        <td class="px-4 py-3.5 text-muted">{{ po.purchase_request?.pr_number }}</td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ rupiah(po.total_amount) }}</td>
                        <td class="px-4 py-3.5"><StatusBadge :status="po.status" /></td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ po.created_at?.slice(0, 10) }}</td>
                        <td class="px-4 py-3.5 text-right">
                            <Link :href="`${base}/${po.id}`" class="text-xs font-semibold text-terracotta hover:underline">Detail</Link>
                        </td>
                    </tr>
                </DataTable>
                <Pagination :paginator="purchaseOrders" />
            </template>
        </SectionCard>
    </AppLayout>
</template>
