<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import SectionCard from '@/Components/SectionCard.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import Btn from '@/Components/Btn.vue';
import Icon from '@/Components/Icon.vue';

defineProps({
    goodsReceipt: { type: Object, required: true },
});
</script>

<template>
    <AppLayout>
        <PageHeader
            :title="goodsReceipt.gr_number"
            :subtitle="`Penerimaan untuk ${goodsReceipt.po_number} dari ${goodsReceipt.vendor}`"
            eyebrow="Berita acara penerimaan"
            back="/procurement/goods-receipts"
        >
            <template #actions>
                <Btn :href="`/procurement/purchase-orders/${goodsReceipt.po_id}`" variant="secondary">
                    <Icon name="file-text" :size="16" />
                    Lihat PO
                </Btn>
            </template>
        </PageHeader>

        <div class="grid gap-6 xl:grid-cols-[1.7fr_1fr]">
            <div class="space-y-6">
                <SectionCard title="Barang diterima" :padded="false">
                    <div class="hidden overflow-x-auto sm:block">
                        <table class="w-full min-w-[680px] text-left text-sm">
                            <thead>
                                <tr class="border-b border-line bg-cream/40">
                                    <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Barang</th>
                                    <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Dipesan</th>
                                    <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Diterima</th>
                                    <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Ditolak</th>
                                    <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Kondisi</th>
                                    <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Catatan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-line/80">
                                <tr v-for="item in goodsReceipt.items" :key="item.id">
                                    <td class="px-5 py-3.5 font-medium text-ink">{{ item.name }}</td>
                                    <td class="px-5 py-3.5 whitespace-nowrap text-muted">{{ item.ordered }} {{ item.unit }}</td>
                                    <td class="px-5 py-3.5 whitespace-nowrap text-sage-ink">{{ item.quantity_received }}</td>
                                    <td class="px-5 py-3.5 whitespace-nowrap" :class="item.quantity_rejected > 0 ? 'text-red-ink' : 'text-muted'">{{ item.quantity_rejected }}</td>
                                    <td class="px-5 py-3.5"><StatusBadge :status="item.condition" :label="item.condition_label" /></td>
                                    <td class="px-5 py-3.5 text-muted">{{ item.note || '—' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <ul class="space-y-3 p-5 sm:hidden">
                        <li v-for="item in goodsReceipt.items" :key="item.id" class="rounded-xl border border-line bg-cream/40 p-4 text-sm">
                            <p class="font-medium text-ink">{{ item.name }}</p>
                            <dl class="mt-3 space-y-1.5 border-t border-line/70 pt-3">
                                <div class="flex items-start justify-between gap-3">
                                    <dt class="shrink-0 text-muted">Dipesan</dt>
                                    <dd class="min-w-0 break-words text-right text-muted">{{ item.ordered }} {{ item.unit }}</dd>
                                </div>
                                <div class="flex items-start justify-between gap-3">
                                    <dt class="shrink-0 text-muted">Diterima</dt>
                                    <dd class="min-w-0 break-words text-right text-sage-ink">{{ item.quantity_received }}</dd>
                                </div>
                                <div class="flex items-start justify-between gap-3">
                                    <dt class="shrink-0 text-muted">Ditolak</dt>
                                    <dd class="min-w-0 break-words text-right" :class="item.quantity_rejected > 0 ? 'text-red-ink' : 'text-muted'">{{ item.quantity_rejected }}</dd>
                                </div>
                                <div class="flex items-start justify-between gap-3">
                                    <dt class="shrink-0 text-muted">Kondisi</dt>
                                    <dd class="min-w-0 break-words text-right"><StatusBadge :status="item.condition" :label="item.condition_label" /></dd>
                                </div>
                                <div class="flex items-start justify-between gap-3">
                                    <dt class="shrink-0 text-muted">Catatan</dt>
                                    <dd class="min-w-0 break-words text-right text-muted">{{ item.note || '—' }}</dd>
                                </div>
                            </dl>
                        </li>
                    </ul>
                </SectionCard>

                <SectionCard v-if="goodsReceipt.note || goodsReceipt.inspection_note" title="Catatan pemeriksaan">
                    <div v-if="goodsReceipt.note" class="mb-3">
                        <p class="text-xs font-semibold tracking-[0.08em] text-muted uppercase">Catatan penerimaan</p>
                        <p class="mt-1 text-sm leading-relaxed text-ink">{{ goodsReceipt.note }}</p>
                    </div>
                    <div v-if="goodsReceipt.inspection_note">
                        <p class="text-xs font-semibold tracking-[0.08em] text-muted uppercase">Hasil pemeriksaan</p>
                        <p class="mt-1 text-sm leading-relaxed text-ink">{{ goodsReceipt.inspection_note }}</p>
                    </div>
                </SectionCard>
            </div>

            <SectionCard title="Ringkasan" tone="peach">
                <div class="mb-4"><StatusBadge :status="goodsReceipt.status" :label="goodsReceipt.status_label" /></div>
                <dl class="space-y-3 text-sm">
                    <div class="flex items-start justify-between gap-3">
                        <dt class="shrink-0 text-muted">Tanggal terima</dt>
                        <dd class="min-w-0 break-words text-right font-medium text-ink">{{ goodsReceipt.received_date }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="shrink-0 text-muted">Penerima</dt>
                        <dd class="min-w-0 break-words text-right text-ink">{{ goodsReceipt.receiver }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="shrink-0 text-muted">Vendor</dt>
                        <dd class="min-w-0 break-words text-right text-ink">{{ goodsReceipt.vendor }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="shrink-0 text-muted">Pemohon</dt>
                        <dd class="min-w-0 break-words text-right text-ink">{{ goodsReceipt.requester }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="shrink-0 text-muted">Purchase order</dt>
                        <dd class="min-w-0 break-words text-right">
                            <Link :href="`/procurement/purchase-orders/${goodsReceipt.po_id}`" class="font-medium text-terracotta hover:underline">{{ goodsReceipt.po_number }}</Link>
                        </dd>
                    </div>
                </dl>
            </SectionCard>
        </div>
    </AppLayout>
</template>
