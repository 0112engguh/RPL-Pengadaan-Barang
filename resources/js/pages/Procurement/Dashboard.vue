<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import StatCard from '@/Components/StatCard.vue';
import SectionCard from '@/Components/SectionCard.vue';
import DataTable from '@/Components/DataTable.vue';
import EmptyState from '@/Components/EmptyState.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import Btn from '@/Components/Btn.vue';
import Icon from '@/Components/Icon.vue';
import { rupiah } from '@/lib/status';

defineProps({
    stats: { type: Object, required: true },
    recent: { type: Array, default: () => [] },
    receipts: { type: Array, default: () => [] },
});

const poColumns = [
    { label: 'No. PO' },
    { label: 'Vendor' },
    { label: 'Nilai' },
    { label: 'Status' },
    { label: 'Dibuat' },
    { label: 'Aksi', class: 'text-right' },
];

const grColumns = [
    { label: 'No. GR' },
    { label: 'No. PO' },
    { label: 'Vendor' },
    { label: 'Tanggal Terima' },
    { label: 'Status' },
    { label: 'Aksi', class: 'text-right' },
];
</script>

<template>
    <AppLayout>
        <PageHeader
            title="Ruang Pengadaan"
            subtitle="Proses PR yang telah disetujui menjadi PO, koordinasikan vendor, dan catat penerimaan barang."
            eyebrow="Ruang kerja staff pengadaan"
        >
            <template #actions>
                <Btn href="/procurement/purchase-requests" variant="secondary">
                    <Icon name="clipboard" :size="16" />
                    PR siap diproses
                </Btn>
                <Btn href="/procurement/goods-receipts">
                    <Icon name="package" :size="16" />
                    Catat penerimaan
                </Btn>
            </template>
        </PageHeader>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
            <StatCard label="PR Siap Diproses" :value="stats.approved_ready" icon="clipboard" tone="peach" href="/procurement/purchase-requests" />
            <StatCard label="Total PO" :value="stats.total_po" icon="file-text" href="/procurement/purchase-orders" />
            <StatCard label="Menunggu Vendor" :value="stats.waiting_vendor" icon="clock" tone="amber" href="/procurement/purchase-orders?status=menunggu_konfirmasi_vendor" />
            <StatCard label="Menunggu Penerimaan" :value="stats.waiting_receipt" icon="truck" tone="cream" href="/procurement/purchase-orders?status=dalam_pengiriman" />
            <StatCard label="Retur Terbuka" :value="stats.open_returns" icon="refresh" tone="red" href="/procurement/returns" />
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-[1.6fr_1fr]">
            <SectionCard title="Purchase Order terbaru" subtitle="Enam PO terakhir yang diterbitkan" :padded="false">
                <template #actions>
                    <Btn href="/procurement/purchase-orders" variant="ghost" size="sm">Lihat semua</Btn>
                </template>

                <EmptyState
                    v-if="!recent.length"
                    title="Belum ada purchase order"
                    message="PO akan muncul setelah Anda memproses PR yang telah disetujui."
                    art="docs"
                    compact
                >
                    <Btn href="/procurement/purchase-requests" size="sm">Proses PR disetujui</Btn>
                </EmptyState>

                <DataTable v-else :columns="poColumns">
                    <tr v-for="po in recent" :key="po.id" class="transition hover:bg-peach/20">
                        <td class="px-4 py-3.5 font-medium whitespace-nowrap text-ink">{{ po.po_number }}</td>
                        <td class="px-4 py-3.5 text-ink">{{ po.vendor }}</td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ rupiah(po.total_amount) }}</td>
                        <td class="px-4 py-3.5"><StatusBadge :status="po.status" /></td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ po.created_at }}</td>
                        <td class="px-4 py-3.5 text-right">
                            <Link :href="`/procurement/purchase-orders/${po.id}`" class="text-xs font-semibold text-terracotta hover:underline">Detail</Link>
                        </td>
                    </tr>
                </DataTable>
            </SectionCard>

            <SectionCard title="Penerimaan terakhir" subtitle="Berita acara yang baru dicatat" :padded="false">
                <EmptyState v-if="!receipts.length" title="Belum ada penerimaan" message="Catat penerimaan saat barang dari vendor tiba." art="truck" compact />
                <DataTable v-else :columns="grColumns">
                    <tr v-for="gr in receipts" :key="gr.id" class="transition hover:bg-peach/20">
                        <td class="px-4 py-3.5 font-medium whitespace-nowrap text-ink">{{ gr.gr_number }}</td>
                        <td class="px-4 py-3.5 text-muted">{{ gr.po_number }}</td>
                        <td class="px-4 py-3.5 text-muted">{{ gr.vendor }}</td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ gr.received_date }}</td>
                        <td class="px-4 py-3.5"><StatusBadge :status="gr.status" /></td>
                        <td class="px-4 py-3.5 text-right">
                            <Link :href="`/procurement/goods-receipts/${gr.id}`" class="text-xs font-semibold text-terracotta hover:underline">Detail</Link>
                        </td>
                    </tr>
                </DataTable>
            </SectionCard>
        </div>
    </AppLayout>
</template>
