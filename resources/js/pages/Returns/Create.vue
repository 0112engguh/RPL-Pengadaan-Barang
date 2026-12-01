<script setup>
import { computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import SectionCard from '@/Components/SectionCard.vue';
import FormField from '@/Components/FormField.vue';
import TextInput from '@/Components/TextInput.vue';
import TextareaInput from '@/Components/TextareaInput.vue';
import SelectInput from '@/Components/SelectInput.vue';
import Btn from '@/Components/Btn.vue';

const props = defineProps({
    purchaseOrder: { type: Object, required: true },
    receipts: { type: Array, default: () => [] },
});

const form = useForm({
    purchase_order_id: props.purchaseOrder.id,
    goods_receipt_id: '',
    reason: '',
    expected_date: '',
});

const receiptOptions = computed(() => props.receipts.map((receipt) => ({
    value: receipt.id,
    label: `${receipt.gr_number} · ${receipt.received_date}`,
})));

function submit() {
    form.post('/procurement/returns');
}
</script>

<template>
    <AppLayout>
        <PageHeader
            title="Buat Permintaan Retur"
            :subtitle="`Ajukan retur atau pengiriman ulang untuk ${purchaseOrder.po_number}.`"
            eyebrow="Retur"
            :back="`/procurement/purchase-orders/${purchaseOrder.id}`"
        />

        <form class="max-w-3xl" @submit.prevent="submit">
            <SectionCard title="Informasi retur">
                <div class="mb-4 rounded-xl border border-line/80 bg-cream/50 p-4 text-sm">
                    <p class="font-medium text-ink">{{ purchaseOrder.po_number }} · {{ purchaseOrder.vendor }}</p>
                    <p class="mt-0.5 text-xs text-muted">Status PO saat ini: {{ purchaseOrder.status }}</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <FormField label="Berita acara terkait" :error="form.errors.goods_receipt_id" hint="Opsional, pilih penerimaan yang bermasalah.">
                        <SelectInput v-model="form.goods_receipt_id" :options="receiptOptions" placeholder="Tidak terkait penerimaan tertentu" />
                    </FormField>
                    <FormField label="Target penyelesaian" :error="form.errors.expected_date">
                        <TextInput v-model="form.expected_date" type="date" :error="form.errors.expected_date" />
                    </FormField>
                </div>

                <div class="mt-4">
                    <FormField label="Alasan retur" :error="form.errors.reason" required hint="Jelaskan barang yang rusak, kurang, atau tidak sesuai.">
                        <TextareaInput v-model="form.reason" placeholder="Contoh: 2 dari 10 unit rusak saat diterima dan tidak dapat digunakan." :error="form.errors.reason" />
                    </FormField>
                </div>

                <div class="mt-6 flex justify-end gap-2.5">
                    <Btn :href="`/procurement/purchase-orders/${purchaseOrder.id}`" variant="secondary">Batal</Btn>
                    <Btn type="submit" :disabled="form.processing">{{ form.processing ? 'Mengirim…' : 'Kirim permintaan retur' }}</Btn>
                </div>
            </SectionCard>
        </form>
    </AppLayout>
</template>
