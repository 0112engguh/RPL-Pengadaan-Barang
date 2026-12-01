<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import SectionCard from '@/Components/SectionCard.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import Btn from '@/Components/Btn.vue';
import Icon from '@/Components/Icon.vue';
import { rupiah } from '@/lib/status';

defineProps({
    purchaseRequest: { type: Object, required: true },
});
</script>

<template>
    <AppLayout>
        <PageHeader
            :title="purchaseRequest.pr_number"
            :subtitle="purchaseRequest.reason"
            eyebrow="PR disetujui"
            back="/procurement/purchase-requests"
        >
            <template #actions>
                <Btn :href="`/procurement/purchase-orders/create?purchase_request_id=${purchaseRequest.id}`">
                    <Icon name="plus" :size="16" />
                    Buat Purchase Order
                </Btn>
            </template>
        </PageHeader>

        <div class="grid gap-6 xl:grid-cols-[1.7fr_1fr]">
            <SectionCard title="Barang yang disetujui" :padded="false">
                <div class="hidden overflow-x-auto sm:block">
                    <table class="w-full min-w-[600px] text-left text-sm">
                        <thead>
                            <tr class="border-b border-line bg-cream/40">
                                <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Barang</th>
                                <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Jumlah</th>
                                <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Harga Acuan</th>
                                <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase text-right">Estimasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line/80">
                            <tr v-for="item in purchaseRequest.items" :key="item.id">
                                <td class="px-5 py-3.5">
                                    <p class="font-medium text-ink">{{ item.name }}</p>
                                    <p class="text-xs text-muted">{{ item.code }}</p>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-ink">{{ item.quantity }} {{ item.unit }}</td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-muted">{{ item.last_price ? rupiah(item.last_price) : '—' }}</td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-right text-muted">{{ item.last_price ? rupiah(item.last_price * item.quantity) : '—' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <ul class="space-y-3 p-5 sm:hidden">
                    <li v-for="item in purchaseRequest.items" :key="item.id" class="rounded-xl border border-line bg-cream/40 p-4 text-sm">
                        <p class="font-medium text-ink">{{ item.name }}</p>
                        <p class="text-xs text-muted">{{ item.code }}</p>
                        <dl class="mt-3 space-y-1.5 border-t border-line/70 pt-3">
                            <div class="flex items-start justify-between gap-3">
                                <dt class="shrink-0 text-muted">Jumlah</dt>
                                <dd class="min-w-0 break-words text-right text-ink">{{ item.quantity }} {{ item.unit }}</dd>
                            </div>
                            <div class="flex items-start justify-between gap-3">
                                <dt class="shrink-0 text-muted">Harga Acuan</dt>
                                <dd class="min-w-0 break-words text-right text-muted">{{ item.last_price ? rupiah(item.last_price) : '—' }}</dd>
                            </div>
                            <div class="flex items-start justify-between gap-3">
                                <dt class="shrink-0 text-muted">Estimasi</dt>
                                <dd class="min-w-0 break-words text-right text-muted">{{ item.last_price ? rupiah(item.last_price * item.quantity) : '—' }}</dd>
                            </div>
                        </dl>
                    </li>
                </ul>
            </SectionCard>

            <SectionCard title="Ringkasan" tone="peach">
                <div class="mb-4"><StatusBadge :status="purchaseRequest.status" :label="purchaseRequest.status_label" /></div>
                <dl class="space-y-3 text-sm">
                    <div class="flex items-start justify-between gap-3">
                        <dt class="shrink-0 text-muted">Pemohon</dt>
                        <dd class="min-w-0 break-words text-right font-medium text-ink">{{ purchaseRequest.requester }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="shrink-0 text-muted">Unit kerja</dt>
                        <dd class="min-w-0 break-words text-right font-medium text-ink">{{ purchaseRequest.work_unit }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="shrink-0 text-muted">Disetujui oleh</dt>
                        <dd class="min-w-0 break-words text-right text-ink">{{ purchaseRequest.approved_by }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="shrink-0 text-muted">Tanggal disetujui</dt>
                        <dd class="min-w-0 break-words text-right text-ink">{{ purchaseRequest.approved_at }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="shrink-0 text-muted">Dibutuhkan</dt>
                        <dd class="min-w-0 break-words text-right text-ink">{{ purchaseRequest.needed_date || '—' }}</dd>
                    </div>
                </dl>
                <p class="mt-5 text-xs leading-relaxed text-muted">
                    Lanjutkan dengan membuat PO, memilih vendor, dan menetapkan harga aktual.
                </p>
            </SectionCard>
        </div>
    </AppLayout>
</template>
