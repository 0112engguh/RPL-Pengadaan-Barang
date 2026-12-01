<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { rupiah } from '@/lib/status';

defineProps({
    purchaseOrder: { type: Object, required: true },
    company: { type: Object, default: () => ({ name: 'SiPBarang', address: '' }) },
});

function printPage() {
    window.print();
}
</script>

<template>
    <Head :title="`Cetak ${purchaseOrder.po_number}`" />
    <div class="min-h-screen bg-white px-6 py-8 text-ink">
        <div class="no-print mx-auto mb-6 flex max-w-4xl items-center justify-between gap-3">
            <Link :href="`/procurement/purchase-orders/${purchaseOrder.id}`" class="text-sm font-medium text-muted hover:text-ink">← Kembali ke detail PO</Link>
            <button type="button" class="rounded-xl border border-ink bg-ink px-4 py-2.5 text-sm font-medium text-ivory" @click="printPage">Cetak dokumen</button>
        </div>

        <div class="mx-auto max-w-4xl border border-line p-8 sm:p-10">
            <header class="flex items-start justify-between gap-6 border-b-2 border-ink pb-5">
                <div>
                    <h1 class="font-serif text-3xl leading-none">{{ company.name }}</h1>
                    <p class="mt-2 max-w-sm text-xs leading-relaxed text-muted">{{ company.address }}</p>
                </div>
                <div class="text-right">
                    <p class="text-[11px] font-semibold tracking-[0.14em] text-muted uppercase">Purchase Order</p>
                    <p class="mt-1 font-serif text-2xl">{{ purchaseOrder.po_number }}</p>
                    <p class="mt-1 text-xs text-muted">{{ purchaseOrder.created_at }}</p>
                </div>
            </header>

            <div class="grid gap-6 py-6 sm:grid-cols-2">
                <div>
                    <p class="text-[11px] font-semibold tracking-[0.12em] text-muted uppercase">Kepada</p>
                    <p class="mt-1.5 font-medium">{{ purchaseOrder.vendor }}</p>
                    <p class="text-sm text-muted">{{ purchaseOrder.vendor_contact }}</p>
                    <p class="text-sm text-muted">{{ purchaseOrder.vendor_phone }}</p>
                    <p class="mt-1 max-w-xs text-sm leading-relaxed text-muted">{{ purchaseOrder.vendor_address }}</p>
                </div>
                <div class="sm:text-right">
                    <p class="text-[11px] font-semibold tracking-[0.12em] text-muted uppercase">Referensi</p>
                    <p class="mt-1.5 text-sm">PR: {{ purchaseOrder.pr_number }}</p>
                    <p class="text-sm">Pemohon: {{ purchaseOrder.requester }}</p>
                    <p class="text-sm">Unit: {{ purchaseOrder.work_unit }}</p>
                    <p class="text-sm">Estimasi tiba: {{ purchaseOrder.expected_date || '—' }}</p>
                </div>
            </div>

            <table class="w-full border-collapse text-left text-sm">
                <thead>
                    <tr class="border-y border-ink">
                        <th class="py-2.5 pr-3 text-[11px] font-semibold tracking-[0.08em] uppercase">Barang</th>
                        <th class="px-3 py-2.5 text-[11px] font-semibold tracking-[0.08em] uppercase">Jumlah</th>
                        <th class="px-3 py-2.5 text-[11px] font-semibold tracking-[0.08em] uppercase">Harga</th>
                        <th class="py-2.5 pl-3 text-right text-[11px] font-semibold tracking-[0.08em] uppercase">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(item, index) in purchaseOrder.items" :key="index" class="border-b border-line">
                        <td class="py-2.5 pr-3">
                            <p class="font-medium">{{ item.name }}</p>
                            <p class="text-xs text-muted">{{ item.code }}</p>
                        </td>
                        <td class="px-3 py-2.5 whitespace-nowrap">{{ item.quantity }} {{ item.unit }}</td>
                        <td class="px-3 py-2.5 whitespace-nowrap">{{ rupiah(item.price) }}</td>
                        <td class="py-2.5 pl-3 text-right whitespace-nowrap">{{ rupiah(item.subtotal) }}</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="py-3 text-right text-xs font-semibold tracking-[0.08em] uppercase">Total</td>
                        <td class="py-3 pl-3 text-right font-serif text-xl whitespace-nowrap">{{ rupiah(purchaseOrder.total_amount) }}</td>
                    </tr>
                </tfoot>
            </table>

            <div class="mt-6 space-y-1 border-t border-line pt-4 text-sm">
                <p><span class="text-muted">Alamat pengiriman:</span> {{ purchaseOrder.delivery_address || '—' }}</p>
                <p v-if="purchaseOrder.delivery_note"><span class="text-muted">Catatan:</span> {{ purchaseOrder.delivery_note }}</p>
            </div>

            <div class="mt-12 grid grid-cols-2 gap-10 text-center text-sm">
                <div>
                    <p class="text-muted">Dibuat oleh,</p>
                    <div class="mt-16 border-t border-ink pt-2">{{ purchaseOrder.created_by }}</div>
                    <p class="text-xs text-muted">Staff Pengadaan</p>
                </div>
                <div>
                    <p class="text-muted">Disetujui vendor,</p>
                    <div class="mt-16 border-t border-ink pt-2">{{ purchaseOrder.vendor }}</div>
                    <p class="text-xs text-muted">Vendor / Supplier</p>
                </div>
            </div>
        </div>
    </div>
</template>
