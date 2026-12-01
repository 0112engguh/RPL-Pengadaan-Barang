<script setup>
import { reactive, ref } from 'vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import Btn from '@/Components/Btn.vue';
import FormField from '@/Components/FormField.vue';
import TextInput from '@/Components/TextInput.vue';
import SelectInput from '@/Components/SelectInput.vue';
import TextareaInput from '@/Components/TextareaInput.vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    registration: {
        type: Object,
        required: true,
    },
});

const businessTypes = [
    { value: 'PT', label: 'Perseroan Terbatas (PT)' },
    { value: 'CV', label: 'Persekutuan Komanditer (CV)' },
    { value: 'UD', label: 'Usaha Dagang (UD)' },
    { value: 'Perorangan', label: 'Perorangan' },
    { value: 'Lainnya', label: 'Lainnya' },
];

const form = useForm({
    company_name: props.registration.company_name,
    business_type: props.registration.business_type,
    company_email: props.registration.company_email,
    company_phone: props.registration.company_phone,
    address: props.registration.address,
    website: props.registration.website || '',
    pic_name: props.registration.pic_name,
    pic_position: props.registration.pic_position,
    pic_phone: props.registration.pic_phone,
    revision_reply: '',

    // File baru jika ingin diganti
    nib_file: null,
    npwp_file: null,
    company_profile_file: null,
    certificate_file: null,
});

const fileMeta = reactive({
    nib: null,
    npwp: null,
    company_profile: null,
    certificate: null,
});

function handleFileUpload(field, event) {
    const file = event.target.files[0];
    if (!file) return;

    if (file.size > 5 * 1024 * 1024) {
        alert('Ukuran file tidak boleh melebihi 5 MB.');
        event.target.value = '';
        return;
    }

    form[field + '_file'] = file;
    fileMeta[field] = {
        name: file.name,
        size: (file.size / 1024 / 1024).toFixed(2) + ' MB',
    };
}

function removeFile(field) {
    form[field + '_file'] = null;
    fileMeta[field] = null;
    const input = document.getElementById(field + '_input');
    if (input) input.value = '';
}

function submit() {
    form.post(`/vendor-registration/revision/${props.registration.registration_number}`, {
        forceFormData: true,
    });
}
</script>

<template>
    <Head title="Revisi Pendaftaran Vendor" />
    <div class="min-h-screen bg-cream py-10 px-5 sm:px-8">
        <div class="mx-auto max-w-3xl">
            <!-- Header -->
            <div class="mb-6 flex items-center justify-between border-b border-line pb-4">
                <Link :href="`/vendor-registration/status?number=${registration.registration_number}&email=${registration.company_email}`" class="inline-flex items-center gap-1.5 text-xs font-medium text-muted hover:text-ink">
                    <Icon name="arrow-left" :size="14" />
                    Kembali ke Status
                </Link>
                <span class="font-mono text-xs text-muted">No: {{ registration.registration_number }}</span>
            </div>

            <!-- Catatan Revisi dari Super Admin -->
            <div class="mb-8 rounded-2xl border border-amber-ink/30 bg-amber-soft p-6 paper-shadow">
                <div class="flex items-start gap-3.5">
                    <Icon name="alert-triangle" :size="24" class="text-amber-ink shrink-0 mt-0.5" />
                    <div class="space-y-1.5">
                        <h2 class="text-base font-bold text-amber-ink">Catatan Perbaikan dari Super Admin</h2>
                        <p class="text-xs text-ink/80">Mohon periksa poin revisi berikut dan lakukan penyesuaian pada data atau berkas dokumen di bawah:</p>
                        <div class="mt-2 rounded-xl border border-amber-ink/20 bg-ivory p-4 text-xs font-medium italic text-ink leading-relaxed">
                            "{{ registration.revision_notes }}"
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Revisi -->
            <form class="rounded-2xl border border-line bg-ivory p-6 sm:p-8 paper-shadow space-y-6" @submit.prevent="submit">
                <div>
                    <h3 class="text-lg font-serif text-ink">Perbarui Data Perusahaan</h3>
                    <p class="text-xs text-muted">Ubah kolom yang diperlukan sesuai arahan catatan revisi.</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <FormField label="Nama Perusahaan" for="company_name" :error="form.errors.company_name" required>
                        <TextInput id="company_name" v-model="form.company_name" :error="form.errors.company_name" />
                    </FormField>

                    <FormField label="Bentuk Badan Usaha" for="business_type" :error="form.errors.business_type" required>
                        <SelectInput id="business_type" v-model="form.business_type" :options="businessTypes" :error="form.errors.business_type" />
                    </FormField>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <span class="text-xs font-medium text-muted">Nomor NPWP (Terkunci)</span>
                        <p class="font-mono text-xs font-semibold text-ink mt-1 bg-cream/70 rounded-lg p-2.5 border border-line">{{ registration.npwp }}</p>
                    </div>
                    <div>
                        <span class="text-xs font-medium text-muted">Nomor NIB (Terkunci)</span>
                        <p class="font-mono text-xs font-semibold text-ink mt-1 bg-cream/70 rounded-lg p-2.5 border border-line">{{ registration.nib }}</p>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <FormField label="Email Perusahaan" for="company_email" :error="form.errors.company_email" required>
                        <TextInput id="company_email" v-model="form.company_email" type="email" :error="form.errors.company_email" />
                    </FormField>

                    <FormField label="Nomor Telepon" for="company_phone" :error="form.errors.company_phone" required>
                        <TextInput id="company_phone" v-model="form.company_phone" :error="form.errors.company_phone" />
                    </FormField>
                </div>

                <FormField label="Alamat Kantor" for="address" :error="form.errors.address" required>
                    <TextareaInput id="address" v-model="form.address" rows="3" :error="form.errors.address" />
                </FormField>

                <FormField label="Website Perusahaan" for="website" :error="form.errors.website">
                    <TextInput id="website" v-model="form.website" :error="form.errors.website" />
                </FormField>

                <div class="border-t border-line/60 pt-6">
                    <h3 class="text-lg font-serif text-ink">Data Penanggung Jawab (PIC)</h3>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <FormField label="Nama Lengkap PIC" for="pic_name" :error="form.errors.pic_name" required>
                        <TextInput id="pic_name" v-model="form.pic_name" :error="form.errors.pic_name" />
                    </FormField>

                    <FormField label="Jabatan PIC" for="pic_position" :error="form.errors.pic_position" required>
                        <TextInput id="pic_position" v-model="form.pic_position" :error="form.errors.pic_position" />
                    </FormField>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <span class="text-xs font-medium text-muted">Email PIC Login (Terkunci)</span>
                        <p class="font-mono text-xs font-semibold text-ink mt-1 bg-cream/70 rounded-lg p-2.5 border border-line">{{ registration.pic_email }}</p>
                    </div>
                    <FormField label="Nomor Telepon / WA PIC" for="pic_phone" :error="form.errors.pic_phone" required>
                        <TextInput id="pic_phone" v-model="form.pic_phone" :error="form.errors.pic_phone" />
                    </FormField>
                </div>

                <!-- Dokumen Pengganti -->
                <div class="border-t border-line/60 pt-6 space-y-4">
                    <div>
                        <h3 class="text-lg font-serif text-ink">Perbarui Dokumen (Jika Diminta)</h3>
                        <p class="text-xs text-muted">Unggah berkas baru hanya jika Anda ingin mengganti berkas yang lama. Jika tidak diganti, sistem tetap menggunakan berkas yang sudah ada.</p>
                    </div>

                    <!-- NIB -->
                    <div class="rounded-xl border border-line bg-cream/30 p-4">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-semibold text-ink">Dokumen NIB Baru:</span>
                            <span v-if="fileMeta.nib" class="text-terracotta font-medium">{{ fileMeta.nib.name }}</span>
                        </div>
                        <input id="nib_input" type="file" accept=".pdf,.jpg,.jpeg,.png" class="mt-2 block w-full text-xs text-muted file:mr-3 file:rounded-lg file:border file:border-line file:bg-ivory file:px-3 file:py-1 file:text-xs file:font-semibold" @change="handleFileUpload('nib', $event)" />
                    </div>

                    <!-- NPWP -->
                    <div class="rounded-xl border border-line bg-cream/30 p-4">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-semibold text-ink">Dokumen NPWP Baru:</span>
                            <span v-if="fileMeta.npwp" class="text-terracotta font-medium">{{ fileMeta.npwp.name }}</span>
                        </div>
                        <input id="npwp_input" type="file" accept=".pdf,.jpg,.jpeg,.png" class="mt-2 block w-full text-xs text-muted file:mr-3 file:rounded-lg file:border file:border-line file:bg-ivory file:px-3 file:py-1 file:text-xs file:font-semibold" @change="handleFileUpload('npwp', $event)" />
                    </div>

                    <!-- Company Profile -->
                    <div class="rounded-xl border border-line bg-cream/30 p-4">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-semibold text-ink">Company Profile Baru:</span>
                            <span v-if="fileMeta.company_profile" class="text-terracotta font-medium">{{ fileMeta.company_profile.name }}</span>
                        </div>
                        <input id="company_profile_input" type="file" accept=".pdf,.jpg,.jpeg,.png" class="mt-2 block w-full text-xs text-muted file:mr-3 file:rounded-lg file:border file:border-line file:bg-ivory file:px-3 file:py-1 file:text-xs file:font-semibold" @change="handleFileUpload('company_profile', $event)" />
                    </div>

                    <!-- Sertifikat -->
                    <div class="rounded-xl border border-line bg-cream/30 p-4">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-semibold text-ink">Sertifikat / Dokumen Pendukung Baru:</span>
                            <span v-if="fileMeta.certificate" class="text-terracotta font-medium">{{ fileMeta.certificate.name }}</span>
                        </div>
                        <input id="certificate_input" type="file" accept=".pdf,.jpg,.jpeg,.png" class="mt-2 block w-full text-xs text-muted file:mr-3 file:rounded-lg file:border file:border-line file:bg-ivory file:px-3 file:py-1 file:text-xs file:font-semibold" @change="handleFileUpload('certificate', $event)" />
                    </div>
                </div>

                <!-- Catatan Balasan Vendor -->
                <div class="border-t border-line/60 pt-6">
                    <FormField label="Catatan Penjelasan Perbaikan (Opsional)" for="reply" hint="Beri tahu admin perubahan apa saja yang telah Anda lakukan">
                        <TextareaInput id="reply" v-model="form.revision_reply" placeholder="Contoh: Dokumen NIB yang baru telah kami unggah dan alamat kantor sudah disesuaikan dengan izin usaha." rows="3" />
                    </FormField>
                </div>

                <!-- Tombol Submit -->
                <div class="flex items-center justify-end gap-3 border-t border-line/60 pt-6">
                    <Btn :href="`/vendor-registration/status?number=${registration.registration_number}&email=${registration.company_email}`" variant="secondary" :disabled="form.processing">
                        Batal
                    </Btn>
                    <Btn type="submit" variant="terracotta" :disabled="form.processing">
                        {{ form.processing ? 'Mengirim perbaikan…' : 'Kirim Ulang Hasil Revisi' }}
                    </Btn>
                </div>
            </form>
        </div>
    </div>
</template>
