<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import SectionCard from '@/Components/SectionCard.vue';
import FormField from '@/Components/FormField.vue';
import TextInput from '@/Components/TextInput.vue';
import TextareaInput from '@/Components/TextareaInput.vue';
import SelectInput from '@/Components/SelectInput.vue';
import Btn from '@/Components/Btn.vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    purchaseOrder: { type: Object, required: true },
});

const today = new Date().toISOString().slice(0, 10);

const form = useForm({
    purchase_order_id: props.purchaseOrder.id,
    received_date: today,
    note: '',
    inspection_note: '',
    items: props.purchaseOrder.items.map((item) => ({
        purchase_order_item_id: item.purchase_order_item_id,
        quantity_received: item.remaining,
        quantity_rejected: 0,
        condition: 'baik',
        note: '',
    })),
});

const conditionOptions = [
    { value: 'baik', label: 'Baik' },
    { value: 'rusak', label: 'Rusak' },
    { value: 'tidak_sesuai', label: 'Tidak sesuai' },
];

function submit() {
    form.post('/procurement/goods-receipts');
}
</script>

<template>
    <AppLayout>
        <PageHeader
            title="Catat Penerimaan Barang"
            :subtitle="`Berita acara untuk ${purchaseOrder.po_number} dari ${purchaseOrder.vendor}.`"
            eyebrow="Penerimaan"
            :back="`/procurement/purchase-orders/${purchaseOrder.id}`"
        />

        <form @submit.prevent="submit">
            <SectionCard title="Informasi penerimaan">
                <div class="grid gap-4 sm:grid-cols-2">
                    <FormField label="Tanggal terima" :error="form.errors.received_date" required>
                        <TextInput v-model="form.received_date" type="date" :max="today" :error="form.errors.received_date" />
                    </FormField>
                    <FormField label="Catatan penerimaan" :error="form.errors.note">
                        <TextInput v-model="form.note" placeholder="Nomor surat jalan, kondisi kemasan, dll." :error="form.errors.note" />
                    </FormField>
                </div>
                <div class="mt-4">
                    <FormField label="Catatan pemeriksaan" :error="form.errors.inspection_note">
                        <TextareaInput v-model="form.inspection_note" placeholder="Hasil pemeriksaan kualitas dan kesesuaian barang" :error="form.errors.inspection_note" />
                    </FormField>
                </div>
            </SectionCard>

            <SectionCard class="mt-6" title="Rincian barang diterima" subtitle="Isi jumlah yang diterima dan ditolak untuk setiap baris PO." :padded="false">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[860px] text-left text-sm">
                        <thead>
                            <tr class="border-b border-line bg-cream/40">
                                <th class="px-4 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Barang</th>
                                <th class="px-4 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Dipesan</th>
                                <th class="px-4 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Sisa</th>
                                <th class="px-4 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Diterima</th>
                                <th class="px-4 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Ditolak</th>
                                <th class="px-4 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Kondisi</th>
                                <th class="px-4 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line/80">
                            <tr v-for="(line, index) in form.items" :key="line.purchase_order_item_id">
                                <td class="px-4 py-3">
                                    <p class="font-medium text-ink">{{ purchaseOrder.items[index].name }}</p>
                                    <p class="text-xs text-muted">{{ purchaseOrder.items[index].code }} · {{ purchaseOrder.items[index].unit }}</p>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-muted">{{ purchaseOrder.items[index].quantity }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-muted">{{ purchaseOrder.items[index].remaining }}</td>
                                <td class="px-4 py-3">
                                    <TextInput v-model="line.quantity_received" type="number" min="0" :max="purchaseOrder.items[index].remaining" class="w-24" />
                                </td>
                                <td class="px-4 py-3">
                                    <TextInput v-model="line.quantity_rejected" type="number" min="0" :max="line.quantity_received" class="w-24" />
                                </td>
                                <td class="px-4 py-3">
                                    <SelectInput v-model="line.condition" :options="conditionOptions" placeholder="Kondisi" class="w-36" />
                                </td>
                                <td class="px-4 py-3">
                                    <TextInput v-model="line.note" placeholder="Opsional" class="w-44" />
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p v-if="form.errors.items" class="px-4 pb-4 text-xs text-red-ink">{{ form.errors.items }}</p>
            </SectionCard>

            <div class="mt-6 flex justify-end gap-2.5">
                <Btn :href="`/procurement/purchase-orders/${purchaseOrder.id}`" variant="secondary">Batal</Btn>
                <Btn type="submit" :disabled="form.processing">
                    <Icon name="package" :size="16" />
                    {{ form.processing ? 'Menyimpan…' : 'Simpan penerimaan' }}
                </Btn>
            </div>
        </form>
    </AppLayout>
</template>
