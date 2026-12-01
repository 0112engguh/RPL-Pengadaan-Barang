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
    categories: { type: Array, default: () => [] },
    units: { type: Array, default: () => [] },
    routePrefix: { type: String, default: 'procurement' },
});

const base = computed(() => `/${props.routePrefix}/items`);

const form = useForm({
    code: '',
    name: '',
    category_id: '',
    unit_of_measure_id: '',
    description: '',
    last_price: '',
    is_active: true,
});

const categoryOptions = computed(() => props.categories.map((category) => ({ value: category.id, label: category.name })));
const unitOptions = computed(() => props.units.map((unit) => ({ value: unit.id, label: `${unit.name} (${unit.symbol})` })));

function submit() {
    form.post(base.value);
}
</script>

<template>
    <AppLayout>
        <PageHeader title="Tambah Barang" subtitle="Tambahkan barang ke katalog pengadaan." eyebrow="Staff pengadaan" :back="base" />

        <form class="max-w-3xl" @submit.prevent="submit">
            <SectionCard title="Data barang">
                <div class="grid gap-4 sm:grid-cols-2">
                    <FormField label="Kode barang" :error="form.errors.code" required>
                        <TextInput v-model="form.code" placeholder="BRG-021" :error="form.errors.code" />
                    </FormField>
                    <FormField label="Nama barang" :error="form.errors.name" required>
                        <TextInput v-model="form.name" placeholder="Kertas A4 80 gsm" :error="form.errors.name" />
                    </FormField>
                    <FormField label="Kategori" :error="form.errors.category_id">
                        <SelectInput v-model="form.category_id" :options="categoryOptions" placeholder="Pilih kategori" />
                    </FormField>
                    <FormField label="Satuan" :error="form.errors.unit_of_measure_id" required>
                        <SelectInput v-model="form.unit_of_measure_id" :options="unitOptions" placeholder="Pilih satuan" />
                    </FormField>
                    <FormField label="Harga terakhir" :error="form.errors.last_price" hint="Digunakan sebagai acuan estimasi pada PR.">
                        <TextInput v-model="form.last_price" type="number" min="0" step="0.01" placeholder="0" :error="form.errors.last_price" />
                    </FormField>
                    <div class="flex items-end pb-3">
                        <label class="flex cursor-pointer items-center gap-2.5 text-sm text-ink">
                            <input v-model="form.is_active" type="checkbox" class="h-4 w-4 rounded border-line accent-terracotta" />
                            Barang aktif dan dapat diajukan
                        </label>
                    </div>
                </div>

                <div class="mt-4">
                    <FormField label="Deskripsi" :error="form.errors.description">
                        <TextareaInput v-model="form.description" placeholder="Spesifikasi atau keterangan barang" :error="form.errors.description" />
                    </FormField>
                </div>

                <div class="mt-6 flex justify-end gap-2.5">
                    <Btn :href="base" variant="secondary">Batal</Btn>
                    <Btn type="submit" :disabled="form.processing">{{ form.processing ? 'Menyimpan…' : 'Simpan barang' }}</Btn>
                </div>
            </SectionCard>
        </form>
    </AppLayout>
</template>
