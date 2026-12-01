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

const props = defineProps({
    returnRecord: { type: Object, required: true },
    mode: { type: String, default: 'procurement' },
});

const isVendor = computed(() => props.mode === 'vendor');
const mode = ref(null);

const canConfirm = computed(() => isVendor.value && props.returnRecord.status === 'diminta');
const canShip = computed(() => isVendor.value && ['diminta', 'dikonfirmasi'].includes(props.returnRecord.status));
const canReject = computed(() => isVendor.value && ['diminta', 'dikonfirmasi'].includes(props.returnRecord.status));
const canComplete = computed(() => !isVendor.value && props.returnRecord.status === 'dikirim_ulang');

const confirmForm = useForm({ resolution_note: '', expected_date: '' });
const shipForm = useForm({ resolution_note: '' });
const rejectForm = useForm({ resolution_note: '' });
const completeForm = useForm({ resolution_note: '' });

const steps = ['diminta', 'dikonfirmasi', 'dikirim_ulang', 'selesai'];
const currentStep = computed(() => {
    if (props.returnRecord.status === 'ditolak') return -1;
    return steps.indexOf(props.returnRecord.status);
});

function post(url, form, event) {
    form.post(url, {
        onFinish: () => form.reset(),
        onSuccess: () => (mode.value = null),
    });
}
</script>

<template>
    <AppLayout>
        <PageHeader
            :title="returnRecord.return_number"
            :subtitle="`${returnRecord.po_number} · ${returnRecord.vendor}`"
            eyebrow="Detail retur"
            :back="isVendor ? '/vendor/returns' : '/procurement/returns'"
        >
            <template #actions>
                <Btn v-if="canReject" variant="danger" @click="mode = 'reject'">
                    <Icon name="x" :size="16" />
                    Tolak retur
                </Btn>
                <Btn v-if="canShip" variant="secondary" @click="mode = 'ship'">
                    <Icon name="truck" :size="16" />
                    Kirim ulang
                </Btn>
                <Btn v-if="canConfirm" @click="mode = 'confirm'">
                    <Icon name="check" :size="16" />
                    Konfirmasi retur
                </Btn>
                <Btn v-if="canComplete" variant="sage" @click="mode = 'complete'">
                    <Icon name="check-circle" :size="16" />
                    Selesaikan retur
                </Btn>
            </template>
        </PageHeader>

        <div class="grid gap-6 xl:grid-cols-[1.7fr_1fr]">
            <div class="space-y-6">
                <SectionCard title="Alasan retur" tone="cream">
                    <p class="text-sm leading-relaxed text-ink">{{ returnRecord.reason }}</p>
                    <div v-if="returnRecord.resolution_note" class="mt-4 border-t border-line/70 pt-3">
                        <p class="text-xs font-semibold tracking-[0.08em] text-muted uppercase">Tanggapan / penyelesaian</p>
                        <p class="mt-1 text-sm leading-relaxed text-ink">{{ returnRecord.resolution_note }}</p>
                    </div>
                </SectionCard>

                <SectionCard title="Progres retur">
                    <div v-if="returnRecord.status === 'ditolak'" class="rounded-xl border border-red-ink/20 bg-red-soft px-4 py-3 text-sm text-red-ink">
                        Retur ini ditolak oleh vendor. Koordinasikan penyelesaian melalui catatan yang tersedia.
                    </div>
                    <ol v-else class="grid gap-3 sm:grid-cols-4">
                        <li v-for="(step, index) in steps" :key="step" class="rounded-xl border px-3 py-3" :class="index <= currentStep ? 'border-terracotta/30 bg-peach/40' : 'border-line bg-cream/40'">
                            <p class="text-[11px] font-semibold" :class="index <= currentStep ? 'text-terracotta' : 'text-muted'">Tahap {{ index + 1 }}</p>
                            <p class="mt-0.5 text-sm font-medium capitalize" :class="index <= currentStep ? 'text-ink' : 'text-muted'">
                                {{ step.replace('_', ' ') }}
                            </p>
                        </li>
                    </ol>
                </SectionCard>
            </div>

            <SectionCard title="Ringkasan" tone="peach">
                <div class="mb-4"><StatusBadge :status="returnRecord.status" :label="returnRecord.status_label" /></div>
                <dl class="space-y-3 text-sm">
                    <div class="flex items-start justify-between gap-3">
                        <dt class="shrink-0 text-muted">Purchase order</dt>
                        <dd class="min-w-0 break-words text-right">
                            <Link :href="`/procurement/purchase-orders/${returnRecord.po_id}`" class="font-medium text-terracotta hover:underline">{{ returnRecord.po_number }}</Link>
                        </dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="shrink-0 text-muted">Berita acara</dt>
                        <dd class="min-w-0 break-words text-right text-ink">{{ returnRecord.gr_number || '—' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="shrink-0 text-muted">Diminta oleh</dt>
                        <dd class="min-w-0 break-words text-right text-ink">{{ returnRecord.requester }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="shrink-0 text-muted">Vendor</dt>
                        <dd class="min-w-0 break-words text-right text-ink">{{ returnRecord.vendor }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="shrink-0 text-muted">Dibuat</dt>
                        <dd class="min-w-0 break-words text-right text-ink">{{ returnRecord.created_at }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="shrink-0 text-muted">Target selesai</dt>
                        <dd class="min-w-0 break-words text-right text-ink">{{ returnRecord.expected_date || '—' }}</dd>
                    </div>
                </dl>
            </SectionCard>
        </div>

        <Modal v-model="mode" :title="mode === 'confirm' ? 'Konfirmasi retur' : mode === 'ship' ? 'Kirim ulang barang' : mode === 'reject' ? 'Tolak retur' : 'Selesaikan retur'">
            <template v-if="mode === 'confirm'">
                <div class="space-y-4">
                    <FormField label="Tanggapan vendor" :error="confirmForm.errors.resolution_note" required>
                        <TextareaInput v-model="confirmForm.resolution_note" placeholder="Contoh: barang pengganti akan dikirim minggu depan." :error="confirmForm.errors.resolution_note" />
                    </FormField>
                    <FormField label="Target pengiriman ulang" :error="confirmForm.errors.expected_date">
                        <TextInput v-model="confirmForm.expected_date" type="date" :error="confirmForm.errors.expected_date" />
                    </FormField>
                </div>
                <div class="mt-5 flex justify-end gap-2.5">
                    <Btn variant="secondary" @click="mode = null">Batal</Btn>
                    <Btn :disabled="confirmForm.processing" @click="post(`/vendor/returns/${returnRecord.id}/confirm`, confirmForm)">Konfirmasi</Btn>
                </div>
            </template>

            <template v-else-if="mode === 'ship'">
                <FormField label="Catatan pengiriman ulang" :error="shipForm.errors.resolution_note" required>
                    <TextareaInput v-model="shipForm.resolution_note" placeholder="Nomor resi, ekspedisi, jumlah barang pengganti…" :error="shipForm.errors.resolution_note" />
                </FormField>
                <div class="mt-5 flex justify-end gap-2.5">
                    <Btn variant="secondary" @click="mode = null">Batal</Btn>
                    <Btn variant="sage" :disabled="shipForm.processing" @click="post(`/vendor/returns/${returnRecord.id}/ship`, shipForm)">Tandai dikirim ulang</Btn>
                </div>
            </template>

            <template v-else-if="mode === 'reject'">
                <FormField label="Alasan penolakan" :error="rejectForm.errors.resolution_note" required>
                    <TextareaInput v-model="rejectForm.resolution_note" placeholder="Jelaskan alasan retur tidak dapat dipenuhi…" :error="rejectForm.errors.resolution_note" />
                </FormField>
                <div class="mt-5 flex justify-end gap-2.5">
                    <Btn variant="secondary" @click="mode = null">Batal</Btn>
                    <Btn variant="danger" :disabled="rejectForm.processing" @click="post(`/vendor/returns/${returnRecord.id}/reject`, rejectForm)">Tolak retur</Btn>
                </div>
            </template>

            <template v-else>
                <FormField label="Catatan penyelesaian" :error="completeForm.errors.resolution_note" hint="Opsional. Catat hasil akhir penanganan retur.">
                    <TextareaInput v-model="completeForm.resolution_note" placeholder="Barang pengganti sudah diterima dengan baik…" :error="completeForm.errors.resolution_note" />
                </FormField>
                <div class="mt-5 flex justify-end gap-2.5">
                    <Btn variant="secondary" @click="mode = null">Batal</Btn>
                    <Btn variant="sage" :disabled="completeForm.processing" @click="post(`/procurement/returns/${returnRecord.id}/complete`, completeForm)">Selesaikan retur</Btn>
                </div>
            </template>
        </Modal>
    </AppLayout>
</template>
