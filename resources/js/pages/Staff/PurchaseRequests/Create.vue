<script setup>
import { computed, ref } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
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
    items: { type: Array, default: () => [] },
    purchaseRequest: { type: Object, default: null },
});

const isEdit = computed(() => !!props.purchaseRequest);

const form = useForm({
    reason: props.purchaseRequest?.reason || '',
    needed_date: props.purchaseRequest?.needed_date
        ? new Date(props.purchaseRequest.needed_date).toISOString().slice(0, 10)
        : '',
    estimated_total: props.purchaseRequest?.estimated_total || 0,
    action: 'draft',
    items: props.purchaseRequest?.items?.length
        ? props.purchaseRequest.items.map((item) => ({ item_id: item.item_id, quantity: item.quantity, note: item.note || '' }))
        : [{ item_id: '', quantity: 1, note: '' }],
});

const submitting = ref(false);

const itemOptions = computed(() => props.items.map((item) => ({
    value: item.id,
    label: `${item.code} · ${item.name}`,
})));
const itemMap = computed(() => Object.fromEntries(props.items.map((item) => [item.id, item])));

function addRow() {
    form.items.push({ item_id: '', quantity: 1, note: '' });
}

function removeRow(index) {
    if (form.items.length === 1) return;
    form.items.splice(index, 1);
}

const estimatedTotal = computed(() => form.items.reduce((total, line) => {
    const item = itemMap.value[line.item_id];
    return total + (item?.last_price || 0) * (Number(line.quantity) || 0);
}, 0));

function submit(action) {
    form.action = action;
    form.estimated_total = estimatedTotal.value;
    submitting.value = true;

    const options = { onFinish: () => (submitting.value = false) };

    if (isEdit.value) {
        form.put(`/staff/purchase-requests/${props.purchaseRequest.id}`, options);
    } else {
        form.post('/staff/purchase-requests', options);
    }
}
</script>

<template>
    <AppLayout>
        <PageHeader
            :title="isEdit ? 'Ubah Purchase Request' : 'Ajukan Purchase Request'"
            subtitle="Jelaskan kebutuhan unit kerja dan pilih barang yang akan diajukan."
            eyebrow="Unit kerja"
            back="/staff/purchase-requests"
        />

        <form class="grid gap-6 xl:grid-cols-[1.7fr_1fr]" @submit.prevent="submit('submit')">
            <div class="space-y-6">
                <SectionCard title="Informasi pengajuan">
                    <div class="space-y-4">
                        <FormField label="Alasan pengadaan" for="reason" :error="form.errors.reason" required hint="Jelaskan singkat mengapa barang ini dibutuhkan.">
                            <TextareaInput id="reason" v-model="form.reason" placeholder="Contoh: Kebutuhan ATK untuk kegiatan rapat triwulan IV…" :error="form.errors.reason" />
                        </FormField>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <FormField label="Tanggal dibutuhkan" for="needed_date" :error="form.errors.needed_date">
                                <TextInput id="needed_date" v-model="form.needed_date" type="date" :error="form.errors.needed_date" />
                            </FormField>
                            <FormField label="Estimasi total" hint="Dihitung otomatis dari harga terakhir barang.">
                                <div class="flex h-11 items-center rounded-xl border border-line bg-cream/60 px-3.5 text-sm font-medium text-ink">
                                    {{ rupiah(estimatedTotal) }}
                                </div>
                            </FormField>
                        </div>
                    </div>
                </SectionCard>

                <SectionCard title="Barang yang diajukan" subtitle="Tambahkan satu baris untuk setiap barang.">
                    <template #actions>
                        <Btn type="button" variant="secondary" size="sm" @click="addRow">
                            <Icon name="plus" :size="14" />
                            Tambah baris
                        </Btn>
                    </template>

                    <div class="space-y-3">
                        <div
                            v-for="(line, index) in form.items"
                            :key="index"
                            class="rounded-xl border border-line/80 bg-cream/40 p-3.5"
                        >
                            <div class="grid gap-3 sm:grid-cols-[1.6fr_auto_auto]">
                                <FormField label="Barang" :error="form.errors[`items.${index}.item_id`]">
                                    <SelectInput v-model="line.item_id" :options="itemOptions" placeholder="Pilih barang" />
                                </FormField>
                                <FormField label="Jumlah" :error="form.errors[`items.${index}.quantity`]">
                                    <TextInput v-model="line.quantity" type="number" min="1" class="sm:w-28" />
                                </FormField>
                                <div class="flex items-end pb-0.5">
                                    <button
                                        type="button"
                                        class="flex h-11 w-11 items-center justify-center rounded-xl border border-line text-muted transition hover:border-red-ink/30 hover:bg-red-soft hover:text-red-ink disabled:opacity-40"
                                        :disabled="form.items.length === 1"
                                        title="Hapus baris"
                                        @click="removeRow(index)"
                                    >
                                        <Icon name="trash" :size="16" />
                                    </button>
                                </div>
                            </div>

                            <div class="mt-3 grid gap-3 sm:grid-cols-[1.6fr_1fr]">
                                <FormField label="Catatan baris (opsional)">
                                    <TextInput v-model="line.note" placeholder="Spesifikasi atau keterangan tambahan" />
                                </FormField>
                                <div v-if="itemMap[line.item_id]" class="flex items-end pb-2.5">
                                    <p class="text-xs text-muted">
                                        Satuan <span class="font-medium text-ink">{{ itemMap[line.item_id].unit_of_measure?.symbol }}</span>
                                        · Harga terakhir <span class="font-medium text-ink">{{ rupiah(itemMap[line.item_id].last_price) }}</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <p v-if="form.errors.items" class="mt-3 text-xs text-red-ink">{{ form.errors.items }}</p>
                </SectionCard>
            </div>

            <div class="space-y-4">
                <SectionCard title="Ringkasan" tone="peach">
                    <dl class="space-y-3 text-sm">
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-muted">Jumlah baris</dt>
                            <dd class="font-medium text-ink">{{ form.items.length }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-muted">Estimasi total</dt>
                            <dd class="font-serif text-xl text-ink">{{ rupiah(estimatedTotal) }}</dd>
                        </div>
                    </dl>

                    <div class="mt-5 space-y-2.5">
                        <Btn type="submit" block :disabled="form.processing">
                            <Icon name="send" :size="16" />
                            {{ form.processing && form.action === 'submit' ? 'Mengirim…' : 'Kirim untuk persetujuan' }}
                        </Btn>
                        <Btn type="button" variant="secondary" block :disabled="form.processing" @click="submit('draft')">
                            {{ form.processing && form.action === 'draft' ? 'Menyimpan…' : 'Simpan sebagai draft' }}
                        </Btn>
                    </div>
                    <p class="mt-3 text-[11px] leading-relaxed text-muted">
                        Draft dapat diubah kapan saja. Setelah dikirim, pengajuan menunggu keputusan approver.
                    </p>
                </SectionCard>

                <SectionCard title="Butuh bantuan?" tone="cream">
                    <p class="text-sm leading-relaxed text-muted">
                        Pastikan barang yang dipilih sudah sesuai kebutuhan unit kerja. Barang baru dapat ditambahkan oleh staff pengadaan.
                    </p>
                    <Link href="/staff/purchase-requests" class="mt-3 inline-block text-xs font-semibold text-terracotta hover:underline">Kembali ke daftar pengajuan</Link>
                </SectionCard>
            </div>
        </form>
    </AppLayout>
</template>
