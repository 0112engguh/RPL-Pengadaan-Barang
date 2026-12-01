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

const props = defineProps({
    routePrefix: { type: String, default: 'procurement' },
});

const base = computed(() => `/${props.routePrefix}/vendors`);

const form = useForm({
    code: '',
    name: '',
    contact_person: '',
    phone: '',
    email: '',
    address: '',
    notes: '',
    is_active: true,
});

function submit() {
    form.post(base.value);
}
</script>

<template>
    <AppLayout>
        <PageHeader title="Tambah Vendor" subtitle="Lengkapi data vendor yang akan menerima purchase order." eyebrow="Staff pengadaan" :back="base" />

        <form class="max-w-3xl" @submit.prevent="submit">
            <SectionCard title="Identitas vendor">
                <div class="grid gap-4 sm:grid-cols-2">
                    <FormField label="Kode vendor" :error="form.errors.code" required>
                        <TextInput v-model="form.code" placeholder="VND-004" :error="form.errors.code" />
                    </FormField>
                    <FormField label="Nama vendor" :error="form.errors.name" required>
                        <TextInput v-model="form.name" placeholder="PT Sumber Makmur" :error="form.errors.name" />
                    </FormField>
                    <FormField label="Nama kontak" :error="form.errors.contact_person">
                        <TextInput v-model="form.contact_person" placeholder="Budi Santoso" :error="form.errors.contact_person" />
                    </FormField>
                    <FormField label="Telepon" :error="form.errors.phone">
                        <TextInput v-model="form.phone" placeholder="021-555-0100" :error="form.errors.phone" />
                    </FormField>
                    <FormField label="Email" :error="form.errors.email">
                        <TextInput v-model="form.email" type="email" placeholder="vendor@perusahaan.id" :error="form.errors.email" />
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
                        <TextareaInput v-model="form.address" placeholder="Alamat lengkap vendor" :error="form.errors.address" />
                    </FormField>
                    <FormField label="Catatan internal" :error="form.errors.notes">
                        <TextareaInput v-model="form.notes" placeholder="Informasi tambahan mengenai vendor" :error="form.errors.notes" />
                    </FormField>
                </div>

                <div class="mt-6 flex justify-end gap-2.5">
                    <Btn :href="base" variant="secondary">Batal</Btn>
                    <Btn type="submit" :disabled="form.processing">{{ form.processing ? 'Menyimpan…' : 'Simpan vendor' }}</Btn>
                </div>
            </SectionCard>
        </form>
    </AppLayout>
</template>
