<script setup>
import { computed } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import SectionCard from '@/Components/SectionCard.vue';
import StatCard from '@/Components/StatCard.vue';
import FormField from '@/Components/FormField.vue';
import TextInput from '@/Components/TextInput.vue';
import SelectInput from '@/Components/SelectInput.vue';
import Btn from '@/Components/Btn.vue';
import DataTable from '@/Components/DataTable.vue';
import Pagination from '@/Components/Pagination.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import Icon from '@/Components/Icon.vue';
import { rupiah } from '@/lib/status';
import { useFilters } from '@/lib/filters';

const props = defineProps({
    filters: { type: Object, required: true },
    stats: { type: Object, required: true },
    purchaseRequests: { type: Object, default: null },
    purchaseOrders: { type: Object, default: null },
    goodsReceipts: { type: Object, default: null },
    byWorkUnit: { type: Array, default: () => [] },
    byVendor: { type: Array, default: () => [] },
    byStatus: { type: Array, default: () => [] },
    routePrefix: { type: String, default: 'admin' },
});

const base = computed(() => `/${props.routePrefix}/reports`);
const { filters, apply } = useFilters({
    start_date: props.filters.start_date,
    end_date: props.filters.end_date,
    type: props.filters.type,
});

const typeOptions = [
    { value: 'pr', label: 'Purchase Request' },
    { value: 'po', label: 'Purchase Order' },
    { value: 'gr', label: 'Penerimaan Barang' },
];

const exportUrl = computed(() => {
    const params = new URLSearchParams({
        start_date: filters.value.start_date,
        end_date: filters.value.end_date,
        type: filters.value.type,
    });
    return `${base.value}/export?${params.toString()}`;
});

const prColumns = [
    { label: 'No. PR' },
    { label: 'Pemohon' },
    { label: 'Unit Kerja' },
    { label: 'Tanggal' },
    { label: 'Status' },
];
const poColumns = [
    { label: 'No. PO' },
    { label: 'No. PR' },
    { label: 'Vendor' },
    { label: 'Nilai' },
    { label: 'Status' },
];
const grColumns = [
    { label: 'No. GR' },
    { label: 'No. PO' },
    { label: 'Vendor' },
    { label: 'Tanggal Terima' },
    { label: 'Status' },
];
</script>

<template>
    <AppLayout>
        <PageHeader
            title="Laporan Pengadaan"
            subtitle="Rekap pengajuan, pesanan, dan penerimaan dalam rentang tanggal tertentu."
            eyebrow="Laporan"
        >
            <template #actions>
                <a :href="exportUrl" class="inline-flex items-center justify-center gap-2 rounded-xl border border-ink bg-ink px-4 py-2.5 text-sm font-medium text-ivory transition hover:bg-ink/90">
                    <Icon name="download" :size="16" />
                    Ekspor CSV
                </a>
            </template>
        </PageHeader>

        <SectionCard class="mb-6">
            <form class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 lg:items-end" @submit.prevent="apply(base)">
                <FormField label="Dari tanggal">
                    <TextInput v-model="filters.start_date" type="date" />
                </FormField>
                <FormField label="Sampai tanggal">
                    <TextInput v-model="filters.end_date" type="date" />
                </FormField>
                <FormField label="Jenis laporan">
                    <SelectInput v-model="filters.type" :options="typeOptions" placeholder="Pilih jenis" />
                </FormField>
                <div class="flex gap-2">
                    <Btn type="submit" variant="secondary">Terapkan</Btn>
                </div>
            </form>
        </SectionCard>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <StatCard label="Total PR" :value="stats.total_pr" icon="file-text" />
            <StatCard label="PR Disetujui" :value="stats.approved_pr" icon="check-circle" tone="sage" />
            <StatCard label="PR Ditolak" :value="stats.rejected_pr" icon="alert-triangle" tone="red" />
            <StatCard label="Total PO" :value="stats.total_po" icon="clipboard" tone="peach" />
            <StatCard label="Nilai PO" :value="rupiah(stats.total_po_value)" icon="bar-chart" />
            <StatCard label="Penerimaan" :value="stats.total_gr" icon="package" />
        </div>

        <SectionCard class="mt-6" :title="filters.type === 'po' ? 'Daftar purchase order' : filters.type === 'gr' ? 'Daftar penerimaan' : 'Daftar purchase request'" :padded="false">
            <template v-if="filters.type === 'pr'">
                <DataTable :columns="prColumns" :empty="!purchaseRequests?.data.length" empty-text="Tidak ada PR pada rentang ini.">
                    <tr v-for="pr in purchaseRequests?.data" :key="pr.id" class="transition hover:bg-peach/20">
                        <td class="px-4 py-3.5 font-medium whitespace-nowrap text-ink">{{ pr.pr_number }}</td>
                        <td class="px-4 py-3.5 text-ink">{{ pr.requester }}</td>
                        <td class="px-4 py-3.5 text-muted">{{ pr.work_unit }}</td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ pr.created_at }}</td>
                        <td class="px-4 py-3.5"><StatusBadge :status="pr.status" :label="pr.status_label" /></td>
                    </tr>
                </DataTable>
                <Pagination v-if="purchaseRequests" :paginator="purchaseRequests" />
            </template>

            <template v-else-if="filters.type === 'po'">
                <DataTable :columns="poColumns" :empty="!purchaseOrders?.data.length" empty-text="Tidak ada PO pada rentang ini.">
                    <tr v-for="po in purchaseOrders?.data" :key="po.id" class="transition hover:bg-peach/20">
                        <td class="px-4 py-3.5 font-medium whitespace-nowrap text-ink">{{ po.po_number }}</td>
                        <td class="px-4 py-3.5 text-muted">{{ po.pr_number }}</td>
                        <td class="px-4 py-3.5 text-ink">{{ po.vendor }}</td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ rupiah(po.total_amount) }}</td>
                        <td class="px-4 py-3.5"><StatusBadge :status="po.status" :label="po.status_label" /></td>
                    </tr>
                </DataTable>
                <Pagination v-if="purchaseOrders" :paginator="purchaseOrders" />
            </template>

            <template v-else>
                <DataTable :columns="grColumns" :empty="!goodsReceipts?.data.length" empty-text="Tidak ada penerimaan pada rentang ini.">
                    <tr v-for="gr in goodsReceipts?.data" :key="gr.id" class="transition hover:bg-peach/20">
                        <td class="px-4 py-3.5 font-medium whitespace-nowrap text-ink">{{ gr.gr_number }}</td>
                        <td class="px-4 py-3.5 text-muted">{{ gr.po_number }}</td>
                        <td class="px-4 py-3.5 text-ink">{{ gr.vendor }}</td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ gr.received_date }}</td>
                        <td class="px-4 py-3.5"><StatusBadge :status="gr.status" :label="gr.status_label" /></td>
                    </tr>
                </DataTable>
                <Pagination v-if="goodsReceipts" :paginator="goodsReceipts" />
            </template>
        </SectionCard>

        <div class="mt-6 grid gap-6 xl:grid-cols-3">
            <SectionCard title="Per unit kerja" :padded="false">
                <ul class="divide-y divide-line/80">
                    <li v-for="unit in byWorkUnit" :key="unit.id" class="flex items-center justify-between gap-3 px-5 py-3 text-sm">
                        <span class="text-ink">{{ unit.name }}</span>
                        <span class="text-xs text-muted">{{ unit.approved_pr }} / {{ unit.total_pr }} disetujui</span>
                    </li>
                    <li v-if="!byWorkUnit.length" class="px-5 py-8 text-center text-sm text-muted">Belum ada data.</li>
                </ul>
            </SectionCard>

            <SectionCard title="Per vendor" :padded="false">
                <ul class="divide-y divide-line/80">
                    <li v-for="vendor in byVendor" :key="vendor.id" class="flex items-center justify-between gap-3 px-5 py-3 text-sm">
                        <span class="text-ink">{{ vendor.name }}</span>
                        <span class="text-xs text-muted">{{ vendor.total_po }} PO · {{ rupiah(vendor.total_value) }}</span>
                    </li>
                    <li v-if="!byVendor.length" class="px-5 py-8 text-center text-sm text-muted">Belum ada data.</li>
                </ul>
            </SectionCard>

            <SectionCard title="Rekap status PR" :padded="false">
                <ul class="divide-y divide-line/80">
                    <li v-for="row in byStatus" :key="row.status" class="flex items-center justify-between gap-3 px-5 py-3 text-sm">
                        <span class="text-muted">{{ row.label }}</span>
                        <span class="font-medium text-ink">{{ row.count }}</span>
                    </li>
                </ul>
            </SectionCard>
        </div>
    </AppLayout>
</template>
