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
    item: { type: Object, required: true },
    categories: { type: Array, default: () => [] },
    units: { type: Array, default: () => [] },
    routePrefix: { type: String, default: 'procurement' },
});

const base = computed(() => `/${props.routePrefix}/items`);

const form = useForm({
    code: props.item.code,
    name: props.item.name,
    category_id: props.item.category_id || '',
    unit_of_measure_id: props.item.unit_of_measure_id || '',
    description: props.item.description || '',
    last_price: props.item.last_price ?? '',
    is_active: props.item.is_active,
});

const categoryOptions = computed(() => props.categories.map((category) => ({ value: category.id, label: category.name })));
const unitOptions = computed(() => props.units.map((unit) => ({ value: unit.id, label: `${unit.name} (${unit.symbol})` })));

function submit() {
    form.put(`${base.value}/${props.item.id}`);
}
</script>

<template>
    <AppLayout>
        <PageHeader title="Ubah Barang" :subtitle="`Perbarui data ${item.name}.`" eyebrow="Staff pengadaan" :back="base" />

        <form class="max-w-3xl" @submit.prevent="submit">
            <SectionCard title="Data barang">
                <div class="grid gap-4 sm:grid-cols-2">
                    <FormField label="Kode barang" :error="form.errors.code" required>
                        <TextInput v-model="form.code" :error="form.errors.code" />
                    </FormField>
                    <FormField label="Nama barang" :error="form.errors.name" required>
                        <TextInput v-model="form.name" :error="form.errors.name" />
                    </FormField>
                    <FormField label="Kategori" :error="form.errors.category_id">
                        <SelectInput v-model="form.category_id" :options="categoryOptions" placeholder="Pilih kategori" />
                    </FormField>
                    <FormField label="Satuan" :error="form.errors.unit_of_measure_id" required>
                        <SelectInput v-model="form.unit_of_measure_id" :options="unitOptions" placeholder="Pilih satuan" />
                    </FormField>
                    <FormField label="Harga terakhir" :error="form.errors.last_price">
                        <TextInput v-model="form.last_price" type="number" min="0" step="0.01" :error="form.errors.last_price" />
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
                        <TextareaInput v-model="form.description" :error="form.errors.description" />
                    </FormField>
                </div>

                <div class="mt-6 flex justify-end gap-2.5">
                    <Btn :href="base" variant="secondary">Batal</Btn>
                    <Btn type="submit" :disabled="form.processing">{{ form.processing ? 'Menyimpan…' : 'Simpan perubahan' }}</Btn>
                </div>
            </SectionCard>
        </form>
    </AppLayout>
</template>
