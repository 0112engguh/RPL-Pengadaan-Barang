<script setup>
import { computed, ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import SectionCard from '@/Components/SectionCard.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import Btn from '@/Components/Btn.vue';
import Icon from '@/Components/Icon.vue';
import Modal from '@/Components/Modal.vue';
import FormField from '@/Components/FormField.vue';
import TextareaInput from '@/Components/TextareaInput.vue';
import { rupiah } from '@/lib/status';

const props = defineProps({
    purchaseRequest: { type: Object, required: true },
});

const pending = computed(() => props.purchaseRequest.status === 'menunggu_persetujuan');
const mode = ref(null);

const approveForm = useForm({ note: '' });
const rejectForm = useForm({ note: '' });

function approve() {
    approveForm.post(`/approver/purchase-requests/${props.purchaseRequest.id}/approve`, {
        onFinish: () => approveForm.reset(),
        onSuccess: () => (mode.value = null),
    });
}

function reject() {
    rejectForm.post(`/approver/purchase-requests/${props.purchaseRequest.id}/reject`, {
        onFinish: () => rejectForm.reset(),
        onSuccess: () => (mode.value = null),
    });
}
</script>

<template>
    <AppLayout>
        <PageHeader
            :title="purchaseRequest.pr_number"
            :subtitle="purchaseRequest.reason"
            eyebrow="Tinjau pengajuan"
            back="/approver/purchase-requests"
        >
            <template v-if="pending" #actions>
                <Btn variant="danger" @click="mode = 'reject'">
                    <Icon name="x" :size="16" />
                    Tolak
                </Btn>
                <Btn variant="sage" @click="mode = 'approve'">
                    <Icon name="check" :size="16" />
                    Setujui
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
                    <p v-else class="py-4 text-sm text-muted">Belum ada riwayat proses.</p>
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
                            <dt class="shrink-0 text-muted">Diajukan</dt>
                            <dd class="min-w-0 break-words text-right text-ink">{{ purchaseRequest.submitted_at || purchaseRequest.created_at }}</dd>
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

                <SectionCard v-if="purchaseRequest.approved_by" title="Keputusan" tone="cream">
                    <p class="text-sm font-medium text-ink">{{ purchaseRequest.approved_by }}</p>
                    <p class="text-xs text-muted">{{ purchaseRequest.approved_at }}</p>
                    <p v-if="purchaseRequest.approval_note" class="mt-2 rounded-lg border border-line/70 bg-ivory px-3 py-2 text-sm text-muted">
                        {{ purchaseRequest.approval_note }}
                    </p>
                </SectionCard>

                <SectionCard v-if="pending" title="Panduan keputusan" tone="cream">
                    <p class="text-sm leading-relaxed text-muted">
                        Pastikan kebutuhan sudah wajar, anggaran tersedia, dan barang sesuai kegiatan unit kerja. Sertakan catatan pada keputusan agar pemohon memahami alasannya.
                    </p>
                </SectionCard>
            </div>
        </div>

        <Modal v-model="mode" :title="mode === 'approve' ? 'Setujui pengajuan' : 'Tolak pengajuan'" max-width="md">
            <template v-if="mode === 'approve'">
                <FormField label="Catatan persetujuan" :error="approveForm.errors.note" hint="Opsional. Contoh: disetujui, gunakan vendor existing.">
                    <TextareaInput v-model="approveForm.note" placeholder="Catatan untuk pemohon…" :error="approveForm.errors.note" />
                </FormField>
                <div class="mt-5 flex justify-end gap-2.5">
                    <Btn variant="secondary" @click="mode = null">Batal</Btn>
                    <Btn variant="sage" :disabled="approveForm.processing" @click="approve">
                        {{ approveForm.processing ? 'Memproses…' : 'Setujui pengajuan' }}
                    </Btn>
                </div>
            </template>
            <template v-else>
                <FormField label="Alasan penolakan" :error="rejectForm.errors.note" required hint="Wajib diisi agar pemohon dapat memperbaiki pengajuan.">
                    <TextareaInput v-model="rejectForm.note" placeholder="Jelaskan alasan penolakan…" :error="rejectForm.errors.note" />
                </FormField>
                <div class="mt-5 flex justify-end gap-2.5">
                    <Btn variant="secondary" @click="mode = null">Batal</Btn>
                    <Btn variant="danger" :disabled="rejectForm.processing" @click="reject">
                        {{ rejectForm.processing ? 'Memproses…' : 'Tolak pengajuan' }}
                    </Btn>
                </div>
            </template>
        </Modal>
    </AppLayout>
</template>
