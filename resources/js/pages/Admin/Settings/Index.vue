<script setup>
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import SectionCard from '@/Components/SectionCard.vue';
import FormField from '@/Components/FormField.vue';
import TextInput from '@/Components/TextInput.vue';
import TextareaInput from '@/Components/TextareaInput.vue';
import Btn from '@/Components/Btn.vue';

const props = defineProps({
    settings: { type: Object, required: true },
});

const form = useForm({
    company_name: props.settings.company_name || '',
    company_address: props.settings.company_address || '',
    pr_prefix: props.settings.pr_prefix || 'PR',
    po_prefix: props.settings.po_prefix || 'PO',
    gr_prefix: props.settings.gr_prefix || 'GR',
    return_prefix: props.settings.return_prefix || 'RET',
});

function submit() {
    form.put('/admin/settings');
}
</script>

<template>
    <AppLayout>
        <PageHeader
            title="Pengaturan Aplikasi"
            subtitle="Atur identitas perusahaan dan format nomor dokumen."
            eyebrow="Super admin"
        />

        <form class="max-w-3xl" @submit.prevent="submit">
            <SectionCard title="Identitas perusahaan">
                <div class="space-y-4">
                    <FormField label="Nama perusahaan" :error="form.errors.company_name" required>
                        <TextInput v-model="form.company_name" placeholder="Nama perusahaan" :error="form.errors.company_name" />
                    </FormField>
                    <FormField label="Alamat" :error="form.errors.company_address" hint="Alamat ini muncul pada dokumen PO yang dicetak.">
                        <TextareaInput v-model="form.company_address" placeholder="Alamat lengkap perusahaan" :error="form.errors.company_address" />
                    </FormField>
                </div>
            </SectionCard>

            <SectionCard class="mt-6" title="Format nomor dokumen" subtitle="Gunakan huruf dan angka. Nomor urut ditambahkan otomatis.">
                <div class="grid gap-4 sm:grid-cols-2">
                    <FormField label="Prefix Purchase Request" :error="form.errors.pr_prefix" required>
                        <TextInput v-model="form.pr_prefix" placeholder="PR" :error="form.errors.pr_prefix" />
                    </FormField>
                    <FormField label="Prefix Purchase Order" :error="form.errors.po_prefix" required>
                        <TextInput v-model="form.po_prefix" placeholder="PO" :error="form.errors.po_prefix" />
                    </FormField>
                    <FormField label="Prefix Penerimaan Barang" :error="form.errors.gr_prefix" required>
                        <TextInput v-model="form.gr_prefix" placeholder="GR" :error="form.errors.gr_prefix" />
                    </FormField>
                    <FormField label="Prefix Retur" :error="form.errors.return_prefix" required>
                        <TextInput v-model="form.return_prefix" placeholder="RET" :error="form.errors.return_prefix" />
                    </FormField>
                </div>
            </SectionCard>

            <div class="mt-6 flex justify-end">
                <Btn type="submit" :disabled="form.processing">{{ form.processing ? 'Menyimpan…' : 'Simpan pengaturan' }}</Btn>
            </div>
        </form>
    </AppLayout>
</template>
