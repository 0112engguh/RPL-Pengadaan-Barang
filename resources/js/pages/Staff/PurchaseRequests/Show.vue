<script setup>
import { computed, ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import SectionCard from '@/Components/SectionCard.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import Btn from '@/Components/Btn.vue';
import Icon from '@/Components/Icon.vue';
import ConfirmDialog from '@/Components/ConfirmDialog.vue';
import { rupiah } from '@/lib/status';

const props = defineProps({
    purchaseRequest: { type: Object, required: true },
});

const editable = computed(() => ['draft', 'ditolak'].includes(props.purchaseRequest.status));
const confirmSubmit = ref(false);
const confirmDelete = ref(false);
const processing = ref(false);

function submitForApproval() {
    processing.value = true;
    router.post(`/staff/purchase-requests/${props.purchaseRequest.id}/submit`, {}, {
        onFinish: () => {
            processing.value = false;
            confirmSubmit.value = false;
        },
    });
}

function destroy() {
    processing.value = true;
    router.delete(`/staff/purchase-requests/${props.purchaseRequest.id}`, {
        onFinish: () => {
            processing.value = false;
            confirmDelete.value = false;
        },
    });
}
</script>

<template>
    <AppLayout>
        <PageHeader
            :title="purchaseRequest.pr_number"
            :subtitle="purchaseRequest.reason"
            eyebrow="Detail purchase request"
            back="/staff/purchase-requests"
        >
            <template #actions>
                <Btn v-if="editable" :href="`/staff/purchase-requests/${purchaseRequest.id}/edit`" variant="secondary">
                    <Icon name="edit" :size="16" />
                    Ubah
                </Btn>
                <Btn v-if="editable" variant="danger" @click="confirmDelete = true">
                    <Icon name="trash" :size="16" />
                    Hapus
                </Btn>
                <Btn v-if="editable" @click="confirmSubmit = true">
                    <Icon name="send" :size="16" />
                    {{ purchaseRequest.status === 'ditolak' ? 'Ajukan ulang' : 'Kirim untuk persetujuan' }}
                </Btn>
            </template>
        </PageHeader>

        <div class="grid gap-6 xl:grid-cols-[1.7fr_1fr]">
            <div class="space-y-6">
                <SectionCard title="Barang yang diajukan" :padded="false">
                    <div class="hidden overflow-x-auto sm:block">
                        <table class="w-full min-w-[560px] text-left text-sm">
                            <thead>
                                <tr class="border-b border-line bg-cream/40">
                                    <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Barang</th>
                                    <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Jumlah</th>
                                    <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Harga Acuan</th>
                                    <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Catatan</th>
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
                                    <td class="px-5 py-3.5 text-muted">{{ item.note || '—' }}</td>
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
                                    <dt class="shrink-0 text-muted">Catatan</dt>
                                    <dd class="min-w-0 break-words text-right text-muted">{{ item.note || '—' }}</dd>
                                </div>
                            </dl>
                        </li>
                    </ul>
                </SectionCard>

                <SectionCard title="Riwayat proses" subtitle="Jejak pengajuan dan keputusan">
                    <ol v-if="purchaseRequest.histories.length" class="relative space-y-5 border-l border-line pl-5">
                        <li v-for="history in purchaseRequest.histories" :key="history.id" class="relative">
                            <span class="absolute top-1.5 -left-[1.6rem] h-2.5 w-2.5 rounded-full border-2 border-ivory" :class="history.action === 'reject' ? 'bg-red-ink' : history.action === 'approve' ? 'bg-sage-ink' : 'bg-terracotta'" />
                            <p class="text-sm font-medium text-ink">
                                {{ history.action === 'submit' ? 'Diajukan untuk persetujuan' : history.action === 'approve' ? 'Disetujui' : 'Ditolak' }}
                            </p>
                            <p v-if="history.note" class="mt-0.5 text-sm text-muted">{{ history.note }}</p>
                            <p class="mt-0.5 text-xs text-muted/80">{{ history.user }} · {{ history.time }}</p>
                        </li>
                    </ol>
                    <p v-else class="py-4 text-sm text-muted">Belum ada riwayat. Pengajuan masih berupa draft.</p>
                </SectionCard>
            </div>

            <div class="space-y-4">
                <SectionCard title="Ringkasan" tone="peach">
                    <div class="mb-4">
                        <StatusBadge :status="purchaseRequest.status" :label="purchaseRequest.status_label" />
                    </div>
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
                            <dt class="shrink-0 text-muted">Dibuat</dt>
                            <dd class="min-w-0 break-words text-right text-ink">{{ purchaseRequest.created_at }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt class="shrink-0 text-muted">Diajukan</dt>
                            <dd class="min-w-0 break-words text-right text-ink">{{ purchaseRequest.submitted_at || '—' }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt class="shrink-0 text-muted">Dibutuhkan</dt>
                            <dd class="min-w-0 break-words text-right text-ink">{{ purchaseRequest.needed_date || '—' }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3 border-t border-line/70 pt-3">
                            <dt class="shrink-0 text-muted">Estimasi total</dt>
                            <dd class="min-w-0 break-words text-right font-serif text-xl text-ink">{{ rupiah(purchaseRequest.estimated_total) }}</dd>
                        </div>
                    </dl>
                </SectionCard>

                <SectionCard v-if="purchaseRequest.approved_by" title="Keputusan approver" tone="cream">
                    <p class="text-sm font-medium text-ink">{{ purchaseRequest.approved_by }}</p>
                    <p class="text-xs text-muted">{{ purchaseRequest.approved_at }}</p>
                    <p v-if="purchaseRequest.approval_note" class="mt-2 rounded-lg border border-line/70 bg-ivory px-3 py-2 text-sm text-muted">
                        {{ purchaseRequest.approval_note }}
                    </p>
                </SectionCard>

                <SectionCard v-if="purchaseRequest.purchase_order" title="Purchase order" tone="sage">
                    <p class="text-sm text-muted">Pengajuan ini telah diproses menjadi:</p>
                    <Link :href="`/procurement/purchase-orders/${purchaseRequest.purchase_order.id}`" class="mt-1 inline-block font-medium text-ink hover:underline">
                        {{ purchaseRequest.purchase_order.po_number }} →
                    </Link>
                    <p class="mt-1 text-xs text-muted">Vendor: {{ purchaseRequest.purchase_order.vendor }}</p>
                    <div class="mt-3">
                        <StatusBadge :status="purchaseRequest.purchase_order.status" />
                    </div>
                </SectionCard>
            </div>
        </div>

        <ConfirmDialog
            v-model="confirmSubmit"
            title="Kirim pengajuan?"
            message="Setelah dikirim, pengajuan akan masuk ke antrean approver dan tidak dapat diubah sampai ada keputusan."
            confirm-label="Ya, kirim"
            :processing="processing"
            @confirm="submitForApproval"
        />
        <ConfirmDialog
            v-model="confirmDelete"
            title="Hapus pengajuan?"
            message="Draft atau pengajuan yang ditolak akan dihapus permanen. Tindakan ini tidak dapat dibatalkan."
            confirm-label="Ya, hapus"
            danger
            :processing="processing"
            @confirm="destroy"
        />
    </AppLayout>
</template>
