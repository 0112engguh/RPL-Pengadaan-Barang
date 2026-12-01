<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import SectionCard from '@/Components/SectionCard.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import Btn from '@/Components/Btn.vue';
import Icon from '@/Components/Icon.vue';
import { rupiah } from '@/lib/status';

const props = defineProps({
    purchaseOrder: { type: Object, required: true },
});

const isOpen = computed(() => !['selesai', 'dibatalkan'].includes(props.purchaseOrder.status));
const canReceive = computed(() => isOpen.value && ['dikonfirmasi_vendor', 'dalam_pengiriman', 'menunggu_penerimaan', 'diterima_sebagian', 'perlu_retur'].includes(props.purchaseOrder.status));
</script>

<template>
    <AppLayout>
        <PageHeader
            :title="purchaseOrder.po_number"
            :subtitle="`${purchaseOrder.vendor} · berdasarkan ${purchaseOrder.pr_number}`"
            eyebrow="Detail purchase order"
            back="/procurement/purchase-orders"
        >
            <template #actions>
                <Btn :href="`/procurement/purchase-orders/${purchaseOrder.id}/print`" variant="secondary">
                    <Icon name="printer" :size="16" />
                    Cetak
                </Btn>
                <Btn :href="`/procurement/purchase-orders/${purchaseOrder.id}/pdf`" variant="secondary">
                    <Icon name="download" :size="16" />
                    Unduh PDF
                </Btn>
                <Btn v-if="isOpen" :href="`/procurement/returns/create?purchase_order_id=${purchaseOrder.id}`" variant="secondary">
                    <Icon name="refresh" :size="16" />
                    Buat retur
                </Btn>
                <Btn v-if="canReceive" :href="`/procurement/goods-receipts/create?purchase_order_id=${purchaseOrder.id}`">
                    <Icon name="package" :size="16" />
                    Catat penerimaan
                </Btn>
            </template>
        </PageHeader>

        <div class="grid gap-6 xl:grid-cols-[1.7fr_1fr]">
            <div class="space-y-6">
                <SectionCard title="Rincian barang" :padded="false">
                    <div class="hidden overflow-x-auto sm:block">
                        <table class="w-full min-w-[760px] text-left text-sm">
                            <thead>
                                <tr class="border-b border-line bg-cream/40">
                                    <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Barang</th>
                                    <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Dipesan</th>
                                    <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Diterima</th>
                                    <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Ditolak</th>
                                    <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Sisa</th>
                                    <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Harga</th>
                                    <th class="px-5 py-3 text-right text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-line/80">
                                <tr v-for="item in purchaseOrder.items" :key="item.id">
                                    <td class="px-5 py-3.5">
                                        <p class="font-medium text-ink">{{ item.name }}</p>
                                        <p class="text-xs text-muted">{{ item.code }}</p>
                                    </td>
                                    <td class="px-5 py-3.5 whitespace-nowrap text-ink">{{ item.quantity }} {{ item.unit }}</td>
                                    <td class="px-5 py-3.5 whitespace-nowrap text-sage-ink">{{ item.received }}</td>
                                    <td class="px-5 py-3.5 whitespace-nowrap" :class="item.rejected > 0 ? 'text-red-ink' : 'text-muted'">{{ item.rejected }}</td>
                                    <td class="px-5 py-3.5 whitespace-nowrap text-muted">{{ item.remaining }}</td>
                                    <td class="px-5 py-3.5 whitespace-nowrap text-muted">{{ rupiah(item.price) }}</td>
                                    <td class="px-5 py-3.5 text-right whitespace-nowrap font-medium text-ink">{{ rupiah(item.subtotal) }}</td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr class="border-t border-line bg-cream/50">
                                    <td colspan="6" class="px-5 py-3.5 text-right text-xs font-semibold tracking-[0.08em] text-muted uppercase">Total</td>
                                    <td class="px-5 py-3.5 text-right font-serif text-xl whitespace-nowrap text-ink">{{ rupiah(purchaseOrder.total_amount) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <ul class="space-y-3 p-5 sm:hidden">
                        <li v-for="item in purchaseOrder.items" :key="item.id" class="rounded-xl border border-line bg-cream/40 p-4 text-sm">
                            <p class="font-medium text-ink">{{ item.name }}</p>
                            <p class="text-xs text-muted">{{ item.code }}</p>
                            <dl class="mt-3 space-y-1.5 border-t border-line/70 pt-3">
                                <div class="flex items-start justify-between gap-3">
                                    <dt class="shrink-0 text-muted">Dipesan</dt>
                                    <dd class="min-w-0 break-words text-right text-ink">{{ item.quantity }} {{ item.unit }}</dd>
                                </div>
                                <div class="flex items-start justify-between gap-3">
                                    <dt class="shrink-0 text-muted">Diterima</dt>
                                    <dd class="min-w-0 break-words text-right text-sage-ink">{{ item.received }}</dd>
                                </div>
                                <div class="flex items-start justify-between gap-3">
                                    <dt class="shrink-0 text-muted">Ditolak</dt>
                                    <dd class="min-w-0 break-words text-right" :class="item.rejected > 0 ? 'text-red-ink' : 'text-muted'">{{ item.rejected }}</dd>
                                </div>
                                <div class="flex items-start justify-between gap-3">
                                    <dt class="shrink-0 text-muted">Sisa</dt>
                                    <dd class="min-w-0 break-words text-right text-muted">{{ item.remaining }}</dd>
                                </div>
                                <div class="flex items-start justify-between gap-3">
                                    <dt class="shrink-0 text-muted">Harga</dt>
                                    <dd class="min-w-0 break-words text-right text-muted">{{ rupiah(item.price) }}</dd>
                                </div>
                                <div class="flex items-start justify-between gap-3">
                                    <dt class="shrink-0 text-muted">Subtotal</dt>
                                    <dd class="min-w-0 break-words text-right font-medium text-ink">{{ rupiah(item.subtotal) }}</dd>
                                </div>
                            </dl>
                        </li>
                    </ul>
                    <div class="flex items-center justify-between border-t border-line bg-cream/50 px-5 py-3.5 sm:hidden">
                        <span class="text-xs font-semibold tracking-[0.08em] text-muted uppercase">Total</span>
                        <span class="font-serif text-xl text-ink">{{ rupiah(purchaseOrder.total_amount) }}</span>
                    </div>
                </SectionCard>

                <SectionCard v-if="purchaseOrder.confirmations.length" title="Riwayat konfirmasi vendor" subtitle="Catatan komunikasi pengiriman">
                    <ol class="relative space-y-5 border-l border-line pl-5">
                        <li v-for="confirmation in purchaseOrder.confirmations" :key="confirmation.id" class="relative">
                            <span class="absolute top-1.5 -left-[1.6rem] h-2.5 w-2.5 rounded-full border-2 border-ivory" :class="confirmation.status === 'terlambat' ? 'bg-red-ink' : 'bg-terracotta'" />
                            <p class="text-sm font-medium text-ink">
                                {{ confirmation.status === 'dikonfirmasi' ? 'Dikonfirmasi vendor' : confirmation.status === 'dikirim' ? 'Barang dikirim' : 'Kendala pengiriman' }}
                            </p>
                            <p v-if="confirmation.note" class="mt-0.5 text-sm text-muted">{{ confirmation.note }}</p>
                            <p class="mt-0.5 text-xs text-muted/80">
                                {{ confirmation.user }} · {{ confirmation.time }}
                                <span v-if="confirmation.estimated_delivery_date"> · Estimasi tiba {{ confirmation.estimated_delivery_date }}</span>
                            </p>
                        </li>
                    </ol>
                </SectionCard>

                <SectionCard v-if="purchaseOrder.receipts.length" title="Penerimaan barang" :padded="false">
                    <ul class="divide-y divide-line/80">
                        <li v-for="receipt in purchaseOrder.receipts" :key="receipt.id" class="flex items-center justify-between gap-3 px-5 py-3.5 text-sm max-sm:flex-wrap">
                            <div class="min-w-0">
                                <p class="font-medium text-ink">{{ receipt.gr_number }}</p>
                                <p class="text-xs text-muted">{{ receipt.received_date }} · {{ receipt.receiver }}</p>
                            </div>
                            <div class="flex items-center gap-3 max-sm:ml-auto">
                                <StatusBadge :status="receipt.status" />
                                <Link :href="`/procurement/goods-receipts/${receipt.id}`" class="text-xs font-semibold text-terracotta hover:underline">Detail</Link>
                            </div>
                        </li>
                    </ul>
                </SectionCard>

                <SectionCard v-if="purchaseOrder.returns.length" title="Retur terkait" :padded="false">
                    <ul class="divide-y divide-line/80">
                        <li v-for="ret in purchaseOrder.returns" :key="ret.id" class="flex items-center justify-between gap-3 px-5 py-3.5 text-sm max-sm:flex-wrap">
                            <p class="min-w-0 font-medium text-ink">{{ ret.return_number }}</p>
                            <div class="flex items-center gap-3 max-sm:ml-auto">
                                <StatusBadge :status="ret.status" :label="ret.status_label" />
                                <Link :href="`/procurement/returns/${ret.id}`" class="text-xs font-semibold text-terracotta hover:underline">Detail</Link>
                            </div>
                        </li>
                    </ul>
                </SectionCard>
            </div>

            <div class="space-y-4">
                <SectionCard title="Ringkasan" tone="peach">
                    <div class="mb-4"><StatusBadge :status="purchaseOrder.status" :label="purchaseOrder.status_label" /></div>
                    <dl class="space-y-3 text-sm">
                        <div class="flex items-start justify-between gap-3">
                            <dt class="shrink-0 text-muted">Vendor</dt>
                            <dd class="min-w-0 break-words text-right font-medium text-ink">{{ purchaseOrder.vendor }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt class="shrink-0 text-muted">Kontak</dt>
                            <dd class="min-w-0 break-words text-right text-ink">{{ purchaseOrder.vendor_contact || '—' }}<br /><span class="text-xs text-muted">{{ purchaseOrder.vendor_phone }}</span></dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt class="shrink-0 text-muted">Dibuat</dt>
                            <dd class="min-w-0 break-words text-right text-ink">{{ purchaseOrder.created_at }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt class="shrink-0 text-muted">Dikonfirmasi</dt>
                            <dd class="min-w-0 break-words text-right text-ink">{{ purchaseOrder.confirmed_at || '—' }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt class="shrink-0 text-muted">Estimasi tiba</dt>
                            <dd class="min-w-0 break-words text-right text-ink">{{ purchaseOrder.expected_date || '—' }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt class="shrink-0 text-muted">Dibuat oleh</dt>
                            <dd class="min-w-0 break-words text-right text-ink">{{ purchaseOrder.created_by }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3 border-t border-line/70 pt-3">
                            <dt class="shrink-0 text-muted">Total</dt>
                            <dd class="min-w-0 break-words text-right font-serif text-xl text-ink">{{ rupiah(purchaseOrder.total_amount) }}</dd>
                        </div>
                    </dl>
                </SectionCard>

                <SectionCard title="Pengiriman" tone="cream">
                    <p class="text-xs font-semibold tracking-[0.08em] text-muted uppercase">Alamat</p>
                    <p class="mt-1 text-sm leading-relaxed text-ink">{{ purchaseOrder.delivery_address || 'Belum ditentukan.' }}</p>
                    <p v-if="purchaseOrder.delivery_note" class="mt-3 text-xs leading-relaxed text-muted">{{ purchaseOrder.delivery_note }}</p>
                </SectionCard>

                <SectionCard title="Alur dokumen">
                    <div class="space-y-2 text-sm">
                        <Link :href="`/procurement/purchase-requests/${purchaseOrder.pr_id}`" class="flex items-center justify-between rounded-lg border border-line/80 bg-cream/40 px-3 py-2.5 text-ink transition hover:border-terracotta/50">
                            <span>Purchase Request</span>
                            <span class="min-w-0 text-xs text-muted [overflow-wrap:anywhere]">{{ purchaseOrder.pr_number }} →</span>
                        </Link>
                        <div class="flex items-center justify-between rounded-lg border border-line/80 bg-cream/40 px-3 py-2.5 text-ink">
                            <span>Purchase Order</span>
                            <span class="min-w-0 text-xs text-muted [overflow-wrap:anywhere]">{{ purchaseOrder.po_number }}</span>
                        </div>
                    </div>
                </SectionCard>
            </div>
        </div>
    </AppLayout>
</template>
