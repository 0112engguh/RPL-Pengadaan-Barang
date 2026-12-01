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
import Icon from '@/Components/Icon.vue';
import { rupiah } from '@/lib/status';

const props = defineProps({
    purchaseRequest: { type: Object, required: true },
    vendors: { type: Array, default: () => [] },
});

const form = useForm({
    purchase_request_id: props.purchaseRequest.id,
    vendor_id: '',
    delivery_address: '',
    delivery_note: '',
    expected_date: '',
    items: props.purchaseRequest.items.map((item) => ({
        item_id: item.item_id,
        quantity: item.quantity,
        price: item.last_price || 0,
    })),
});

const vendorOptions = computed(() => props.vendors.map((vendor) => ({ value: vendor.id, label: `${vendor.code} · ${vendor.name}` })));

const total = computed(() => form.items.reduce(
    (sum, line) => sum + (Number(line.quantity) || 0) * (Number(line.price) || 0),
    0,
));

function submit() {
    form.post('/procurement/purchase-orders');
}
</script>

<template>
    <AppLayout>
        <PageHeader
            title="Buat Purchase Order"
            :subtitle="`Terbitkan PO berdasarkan ${purchaseRequest.pr_number}.`"
            eyebrow="Purchase order"
            :back="`/procurement/purchase-requests/${purchaseRequest.id}`"
        />

        <form class="grid gap-6 xl:grid-cols-[1.7fr_1fr]" @submit.prevent="submit">
            <div class="space-y-6">
                <SectionCard title="Tujuan pengadaan" tone="cream">
                    <dl class="grid gap-3 text-sm sm:grid-cols-3">
                        <div>
                            <dt class="text-xs text-muted">Pemohon</dt>
                            <dd class="mt-0.5 font-medium text-ink">{{ purchaseRequest.requester }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-muted">Unit kerja</dt>
                            <dd class="mt-0.5 font-medium text-ink">{{ purchaseRequest.work_unit }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-muted">Alasan</dt>
                            <dd class="mt-0.5 text-ink">{{ purchaseRequest.reason }}</dd>
                        </div>
                    </dl>
                </SectionCard>

                <SectionCard title="Data vendor & pengiriman">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <FormField label="Vendor" :error="form.errors.vendor_id" required>
                            <SelectInput v-model="form.vendor_id" :options="vendorOptions" placeholder="Pilih vendor" :error="form.errors.vendor_id" />
                        </FormField>
                        <FormField label="Perkiraan tanggal tiba" :error="form.errors.expected_date">
                            <TextInput v-model="form.expected_date" type="date" :error="form.errors.expected_date" />
                        </FormField>
                    </div>
                    <div class="mt-4 space-y-4">
                        <FormField label="Alamat pengiriman" :error="form.errors.delivery_address">
                            <TextareaInput v-model="form.delivery_address" placeholder="Alamat tujuan barang dikirim" :error="form.errors.delivery_address" />
                        </FormField>
                        <FormField label="Catatan pengiriman" :error="form.errors.delivery_note">
                            <TextareaInput v-model="form.delivery_note" placeholder="Instruksi khusus untuk vendor" :error="form.errors.delivery_note" />
                        </FormField>
                    </div>
                </SectionCard>

                <SectionCard title="Rincian harga" subtitle="Sesuaikan harga aktual dari vendor." :padded="false">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[680px] text-left text-sm">
                            <thead>
                                <tr class="border-b border-line bg-cream/40">
                                    <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Barang</th>
                                    <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Jumlah</th>
                                    <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Harga Satuan</th>
                                    <th class="px-5 py-3 text-right text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-line/80">
                                <tr v-for="(line, index) in form.items" :key="line.item_id">
                                    <td class="px-5 py-3.5">
                                        <p class="font-medium text-ink">{{ purchaseRequest.items[index].name }}</p>
                                        <p class="text-xs text-muted">{{ purchaseRequest.items[index].code }} · {{ purchaseRequest.items[index].unit }}</p>
                                        <p v-if="form.errors[`items.${index}.price`]" class="mt-1 text-xs text-red-ink">{{ form.errors[`items.${index}.price`] }}</p>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <TextInput v-model="line.quantity" type="number" min="1" class="w-24" />
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <TextInput v-model="line.price" type="number" min="0" step="0.01" class="w-40" />
                                    </td>
                                    <td class="px-5 py-3.5 text-right whitespace-nowrap font-medium text-ink">
                                        {{ rupiah((Number(line.quantity) || 0) * (Number(line.price) || 0)) }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </SectionCard>
            </div>

            <div class="space-y-4">
                <SectionCard title="Total purchase order" tone="peach">
                    <p class="font-serif text-4xl leading-none text-ink">{{ rupiah(total) }}</p>
                    <p class="mt-2 text-xs text-muted">{{ form.items.length }} baris barang</p>
                    <div class="mt-5">
                        <Btn type="submit" block :disabled="form.processing">
                            <Icon name="send" :size="16" />
                            {{ form.processing ? 'Menerbitkan…' : 'Terbitkan PO' }}
                        </Btn>
                    </div>
                    <p class="mt-3 text-[11px] leading-relaxed text-muted">
                        PO akan dikirim ke vendor untuk dikonfirmasi. Pastikan vendor dan harga sudah benar.
                    </p>
                </SectionCard>
            </div>
        </form>
    </AppLayout>
</template>
