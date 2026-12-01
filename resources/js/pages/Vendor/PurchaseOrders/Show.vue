<script setup>
import { computed, ref } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import SectionCard from '@/Components/SectionCard.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import Btn from '@/Components/Btn.vue';
import Icon from '@/Components/Icon.vue';
import Modal from '@/Components/Modal.vue';
import FormField from '@/Components/FormField.vue';
import TextInput from '@/Components/TextInput.vue';
import TextareaInput from '@/Components/TextareaInput.vue';
import { rupiah } from '@/lib/status';

const props = defineProps({
    purchaseOrder: { type: Object, required: true },
});

const mode = ref(null);
const canConfirm = computed(() => props.purchaseOrder.status === 'menunggu_konfirmasi_vendor');
const canShip = computed(() => ['dikonfirmasi_vendor', 'dalam_pengiriman'].includes(props.purchaseOrder.status));
const isOpen = computed(() => !['selesai', 'dibatalkan'].includes(props.purchaseOrder.status));

const confirmForm = useForm({ estimated_delivery_date: '', note: '' });
const shipForm = useForm({ estimated_delivery_date: '', note: '' });
const delayForm = useForm({ estimated_delivery_date: '', note: '' });

function submitConfirm() {
    confirmForm.post(`/vendor/purchase-orders/${props.purchaseOrder.id}/confirm`, {
        onFinish: () => confirmForm.reset(),
        onSuccess: () => (mode.value = null),
    });
}

function submitShip() {
    shipForm.post(`/vendor/purchase-orders/${props.purchaseOrder.id}/ship`, {
        onFinish: () => shipForm.reset(),
        onSuccess: () => (mode.value = null),
    });
}

function submitDelay() {
    delayForm.post(`/vendor/purchase-orders/${props.purchaseOrder.id}/delay`, {
        onFinish: () => delayForm.reset(),
        onSuccess: () => (mode.value = null),
    });
}
</script>

<template>
    <AppLayout>
        <PageHeader
            :title="purchaseOrder.po_number"
            :subtitle="`${purchaseOrder.requester} · ${purchaseOrder.pr_number}`"
            eyebrow="Purchase order"
            back="/vendor/purchase-orders"
        >
            <template #actions>
                <Btn v-if="isOpen" variant="secondary" @click="mode = 'delay'">
                    <Icon name="alert-triangle" :size="16" />
                    Laporkan kendala
                </Btn>
                <Btn v-if="canShip" variant="sage" @click="mode = 'ship'">
                    <Icon name="truck" :size="16" />
                    Kirim barang
                </Btn>
                <Btn v-if="canConfirm" @click="mode = 'confirm'">
                    <Icon name="check" :size="16" />
                    Konfirmasi PO
                </Btn>
            </template>
        </PageHeader>

        <div class="grid gap-6 xl:grid-cols-[1.7fr_1fr]">
            <div class="space-y-6">
                <SectionCard title="Rincian pesanan" :padded="false">
                    <div class="hidden overflow-x-auto sm:block">
                        <table class="w-full min-w-[560px] text-left text-sm">
                            <thead>
                                <tr class="border-b border-line bg-cream/40">
                                    <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Barang</th>
                                    <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Jumlah</th>
                                    <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Harga</th>
                                    <th class="px-5 py-3 text-right text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-line/80">
                                <tr v-for="(item, index) in purchaseOrder.items" :key="index">
                                    <td class="px-5 py-3.5">
                                        <p class="font-medium text-ink">{{ item.name }}</p>
                                        <p class="text-xs text-muted">{{ item.code }}</p>
                                    </td>
                                    <td class="px-5 py-3.5 whitespace-nowrap text-ink">{{ item.quantity }} {{ item.unit }}</td>
                                    <td class="px-5 py-3.5 whitespace-nowrap text-muted">{{ rupiah(item.price) }}</td>
                                    <td class="px-5 py-3.5 text-right whitespace-nowrap font-medium text-ink">{{ rupiah(item.subtotal) }}</td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr class="border-t border-line bg-cream/50">
                                    <td colspan="3" class="px-5 py-3.5 text-right text-xs font-semibold tracking-[0.08em] text-muted uppercase">Total</td>
                                    <td class="px-5 py-3.5 text-right font-serif text-xl whitespace-nowrap text-ink">{{ rupiah(purchaseOrder.total_amount) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <ul class="space-y-3 p-5 sm:hidden">
                        <li v-for="(item, index) in purchaseOrder.items" :key="index" class="rounded-xl border border-line bg-cream/40 p-4 text-sm">
                            <p class="font-medium text-ink">{{ item.name }}</p>
                            <p class="text-xs text-muted">{{ item.code }}</p>
                            <dl class="mt-3 space-y-1.5 border-t border-line/70 pt-3">
                                <div class="flex items-start justify-between gap-3">
                                    <dt class="shrink-0 text-muted">Jumlah</dt>
                                    <dd class="min-w-0 break-words text-right text-ink">{{ item.quantity }} {{ item.unit }}</dd>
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

                <SectionCard title="Riwayat konfirmasi & pengiriman">
                    <ol v-if="purchaseOrder.confirmations.length" class="relative space-y-5 border-l border-line pl-5">
                        <li v-for="confirmation in purchaseOrder.confirmations" :key="confirmation.id" class="relative">
                            <span class="absolute top-1.5 -left-[1.6rem] h-2.5 w-2.5 rounded-full border-2 border-ivory" :class="confirmation.status === 'terlambat' ? 'bg-red-ink' : 'bg-terracotta'" />
                            <p class="text-sm font-medium text-ink">
                                {{ confirmation.status === 'dikonfirmasi' ? 'PO dikonfirmasi' : confirmation.status === 'dikirim' ? 'Barang dikirim' : 'Kendala pengiriman' }}
                            </p>
                            <p v-if="confirmation.note" class="mt-0.5 text-sm text-muted">{{ confirmation.note }}</p>
                            <p class="mt-0.5 text-xs text-muted/80">
                                {{ confirmation.time }}
                                <span v-if="confirmation.estimated_delivery_date"> · Estimasi tiba {{ confirmation.estimated_delivery_date }}</span>
                            </p>
                        </li>
                    </ol>
                    <p v-else class="py-4 text-sm text-muted">Belum ada konfirmasi. Konfirmasi PO agar pengadaan dapat memantau pengiriman.</p>
                </SectionCard>

                <SectionCard v-if="purchaseOrder.returns.length" title="Retur terkait" :padded="false">
                    <ul class="divide-y divide-line/80">
                        <li v-for="ret in purchaseOrder.returns" :key="ret.id" class="flex items-center justify-between gap-3 px-5 py-3.5 text-sm max-sm:flex-wrap">
                            <p class="min-w-0 font-medium text-ink">{{ ret.return_number }}</p>
                            <div class="flex items-center gap-3 max-sm:ml-auto">
                                <StatusBadge :status="ret.status" :label="ret.status_label" />
                                <Link :href="`/vendor/returns/${ret.id}`" class="text-xs font-semibold text-terracotta hover:underline">Detail</Link>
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
                            <dt class="shrink-0 text-muted">Pemohon</dt>
                            <dd class="min-w-0 break-words text-right font-medium text-ink">{{ purchaseOrder.requester }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt class="shrink-0 text-muted">Diterbitkan</dt>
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
                    </dl>
                </SectionCard>

                <SectionCard title="Pengiriman" tone="cream">
                    <p class="text-xs font-semibold tracking-[0.08em] text-muted uppercase">Alamat tujuan</p>
                    <p class="mt-1 text-sm leading-relaxed text-ink">{{ purchaseOrder.delivery_address || 'Belum ditentukan.' }}</p>
                    <p v-if="purchaseOrder.delivery_note" class="mt-3 text-xs leading-relaxed text-muted">{{ purchaseOrder.delivery_note }}</p>
                </SectionCard>

                <SectionCard v-if="canConfirm" title="Langkah berikutnya" tone="sage">
                    <p class="text-sm leading-relaxed text-muted">
                        Konfirmasi PO untuk menyatakan kesanggupan memenuhi pesanan. Setelah itu Anda dapat memperbarui status pengiriman.
                    </p>
                </SectionCard>
            </div>
        </div>

        <Modal v-model="mode" :title="mode === 'confirm' ? 'Konfirmasi purchase order' : mode === 'ship' ? 'Kirim barang' : 'Laporkan kendala pengiriman'">
            <template v-if="mode === 'confirm'">
                <div class="space-y-4">
                    <FormField label="Estimasi tanggal tiba" :error="confirmForm.errors.estimated_delivery_date">
                        <TextInput v-model="confirmForm.estimated_delivery_date" type="date" :error="confirmForm.errors.estimated_delivery_date" />
                    </FormField>
                    <FormField label="Catatan" :error="confirmForm.errors.note">
                        <TextareaInput v-model="confirmForm.note" placeholder="Catatan untuk staff pengadaan…" :error="confirmForm.errors.note" />
                    </FormField>
                </div>
                <div class="mt-5 flex justify-end gap-2.5">
                    <Btn variant="secondary" @click="mode = null">Batal</Btn>
                    <Btn :disabled="confirmForm.processing" @click="submitConfirm">{{ confirmForm.processing ? 'Memproses…' : 'Konfirmasi PO' }}</Btn>
                </div>
            </template>

            <template v-else-if="mode === 'ship'">
                <div class="space-y-4">
                    <FormField label="Catatan pengiriman" :error="shipForm.errors.note" required hint="Contoh: nomor resi, ekspedisi, jumlah koli.">
                        <TextareaInput v-model="shipForm.note" placeholder="Detail pengiriman…" :error="shipForm.errors.note" />
                    </FormField>
                    <FormField label="Estimasi tanggal tiba" :error="shipForm.errors.estimated_delivery_date">
                        <TextInput v-model="shipForm.estimated_delivery_date" type="date" :error="shipForm.errors.estimated_delivery_date" />
                    </FormField>
                </div>
                <div class="mt-5 flex justify-end gap-2.5">
                    <Btn variant="secondary" @click="mode = null">Batal</Btn>
                    <Btn variant="sage" :disabled="shipForm.processing" @click="submitShip">{{ shipForm.processing ? 'Memproses…' : 'Tandai dikirim' }}</Btn>
                </div>
            </template>

            <template v-else>
                <div class="space-y-4">
                    <FormField label="Alasan kendala" :error="delayForm.errors.note" required>
                        <TextareaInput v-model="delayForm.note" placeholder="Jelaskan kendala pengiriman…" :error="delayForm.errors.note" />
                    </FormField>
                    <FormField label="Estimasi tanggal tiba berikutnya" :error="delayForm.errors.estimated_delivery_date">
                        <TextInput v-model="delayForm.estimated_delivery_date" type="date" :error="delayForm.errors.estimated_delivery_date" />
                    </FormField>
                </div>
                <div class="mt-5 flex justify-end gap-2.5">
                    <Btn variant="secondary" @click="mode = null">Batal</Btn>
                    <Btn variant="danger" :disabled="delayForm.processing" @click="submitDelay">{{ delayForm.processing ? 'Memproses…' : 'Kirim laporan' }}</Btn>
                </div>
            </template>
        </Modal>
    </AppLayout>
</template>
