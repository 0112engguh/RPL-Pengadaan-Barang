<script setup>
import { computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import SectionCard from '@/Components/SectionCard.vue';
import FormField from '@/Components/FormField.vue';
import TextInput from '@/Components/TextInput.vue';
import TextareaInput from '@/Components/TextareaInput.vue';
import Btn from '@/Components/Btn.vue';

const props = defineProps({ vendor: { type: Object, required: true }, routePrefix: { type: String, default: 'procurement' } });

const base = computed(() => `/${props.routePrefix}/vendors`);

const form = useForm({
    code: props.vendor.code,
    name: props.vendor.name,
    contact_person: props.vendor.contact_person || '',
    phone: props.vendor.phone || '',
    email: props.vendor.email || '',
    address: props.vendor.address || '',
    notes: props.vendor.notes || '',
    is_active: props.vendor.is_active,
});

function submit() {
    form.put(`${base.value}/${props.vendor.id}`);
}
</script>

<template>
    <AppLayout>
        <PageHeader title="Ubah Vendor" :subtitle="`Perbarui data ${vendor.name}.`" eyebrow="Staff pengadaan" :back="base" />

        <form class="max-w-3xl" @submit.prevent="submit">
            <SectionCard title="Identitas vendor">
                <div class="grid gap-4 sm:grid-cols-2">
                    <FormField label="Kode vendor" :error="form.errors.code" required>
                        <TextInput v-model="form.code" :error="form.errors.code" />
                    </FormField>
                    <FormField label="Nama vendor" :error="form.errors.name" required>
                        <TextInput v-model="form.name" :error="form.errors.name" />
                    </FormField>
                    <FormField label="Nama kontak" :error="form.errors.contact_person">
                        <TextInput v-model="form.contact_person" :error="form.errors.contact_person" />
                    </FormField>
                    <FormField label="Telepon" :error="form.errors.phone">
                        <TextInput v-model="form.phone" :error="form.errors.phone" />
                    </FormField>
                    <FormField label="Email" :error="form.errors.email">
                        <TextInput v-model="form.email" type="email" :error="form.errors.email" />
                    </FormField>
                    <div class="flex items-end pb-3">
                        <label class="flex cursor-pointer items-center gap-2.5 text-sm text-ink">
                            <input v-model="form.is_active" type="checkbox" class="h-4 w-4 rounded border-line accent-terracotta" />
                            Vendor aktif dan dapat dipilih pada PO
                        </label>
                    </div>
                </div>

                <div class="mt-4 space-y-4">
                    <FormField label="Alamat" :error="form.errors.address">
                        <TextareaInput v-model="form.address" :error="form.errors.address" />
                    </FormField>
                    <FormField label="Catatan internal" :error="form.errors.notes">
                        <TextareaInput v-model="form.notes" :error="form.errors.notes" />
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
