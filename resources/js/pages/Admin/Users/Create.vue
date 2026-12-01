<script setup>
import { computed, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import SectionCard from '@/Components/SectionCard.vue';
import FormField from '@/Components/FormField.vue';
import TextInput from '@/Components/TextInput.vue';
import SelectInput from '@/Components/SelectInput.vue';
import Btn from '@/Components/Btn.vue';

const props = defineProps({
    workUnits: { type: Array, default: () => [] },
    vendors: { type: Array, default: () => [] },
    roles: { type: Object, default: () => ({}) },
});

const form = useForm({
    name: '',
    email: '',
    password: '',
    role: 'staff',
    work_unit_id: '',
    vendor_id: '',
    phone: '',
    is_active: true,
});

const roleOptions = computed(() => Object.entries(props.roles).map(([value, label]) => ({ value, label })));
const workUnitOptions = computed(() => props.workUnits.map((unit) => ({ value: unit.id, label: unit.name })));
const vendorOptions = computed(() => props.vendors.map((vendor) => ({ value: vendor.id, label: vendor.name })));

watch(() => form.role, (role) => {
    if (role !== 'staff') form.work_unit_id = '';
    if (role !== 'vendor') form.vendor_id = '';
});

function submit() {
    form.post('/admin/users');
}
</script>

<template>
    <AppLayout>
        <PageHeader title="Tambah Pengguna" subtitle="Buat akun baru dan tentukan perannya dalam alur pengadaan." eyebrow="Super admin" back="/admin/users" />

        <form class="max-w-3xl" @submit.prevent="submit">
            <SectionCard title="Akun pengguna">
                <div class="grid gap-4 sm:grid-cols-2">
                    <FormField label="Nama lengkap" :error="form.errors.name" required>
                        <TextInput v-model="form.name" placeholder="Nama pengguna" :error="form.errors.name" />
                    </FormField>
                    <FormField label="Email" :error="form.errors.email" required>
                        <TextInput v-model="form.email" type="email" placeholder="nama@perusahaan.local" :error="form.errors.email" />
                    </FormField>
                    <FormField label="Password" :error="form.errors.password" required hint="Minimal 8 karakter.">
                        <TextInput v-model="form.password" type="password" placeholder="••••••••" :error="form.errors.password" />
                    </FormField>
                    <FormField label="Telepon" :error="form.errors.phone">
                        <TextInput v-model="form.phone" placeholder="0812-3456-7890" :error="form.errors.phone" />
                    </FormField>
                    <FormField label="Role" :error="form.errors.role" required>
                        <SelectInput v-model="form.role" :options="roleOptions" placeholder="Pilih role" />
                    </FormField>
                    <div class="flex items-end pb-3">
                        <label class="flex cursor-pointer items-center gap-2.5 text-sm text-ink">
                            <input v-model="form.is_active" type="checkbox" class="h-4 w-4 rounded border-line accent-terracotta" />
                            Akun aktif dan dapat masuk
                        </label>
                    </div>
                    <FormField v-if="form.role === 'staff'" label="Unit kerja" :error="form.errors.work_unit_id" required>
                        <SelectInput v-model="form.work_unit_id" :options="workUnitOptions" placeholder="Pilih unit kerja" />
                    </FormField>
                    <FormField v-if="form.role === 'vendor'" label="Vendor" :error="form.errors.vendor_id" required>
                        <SelectInput v-model="form.vendor_id" :options="vendorOptions" placeholder="Pilih vendor" />
                    </FormField>
                </div>

                <div class="mt-6 flex justify-end gap-2.5">
                    <Btn href="/admin/users" variant="secondary">Batal</Btn>
                    <Btn type="submit" :disabled="form.processing">{{ form.processing ? 'Menyimpan…' : 'Simpan pengguna' }}</Btn>
                </div>
            </SectionCard>
        </form>
    </AppLayout>
</template>
