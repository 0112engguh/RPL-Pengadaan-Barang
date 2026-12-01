<script setup>
import { ref, reactive } from 'vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import ArtLine from '@/Components/ArtLine.vue';
import Btn from '@/Components/Btn.vue';
import SipbarangSymbol from '@/Components/SipbarangSymbol.vue';
import FormField from '@/Components/FormField.vue';
import TextInput from '@/Components/TextInput.vue';
import SelectInput from '@/Components/SelectInput.vue';
import TextareaInput from '@/Components/TextareaInput.vue';
import Icon from '@/Components/Icon.vue';

const step = ref(1);

const businessTypes = [
    { value: 'PT', label: 'Perseroan Terbatas (PT)' },
    { value: 'CV', label: 'Persekutuan Komanditer (CV)' },
    { value: 'UD', label: 'Usaha Dagang (UD)' },
    { value: 'Perorangan', label: 'Perorangan' },
    { value: 'Lainnya', label: 'Lainnya' },
];

const form = useForm({
    // Step 1: Data Perusahaan
    company_name: '',
    business_type: 'PT',
    npwp: '',
    nib: '',
    company_email: '',
    company_phone: '',
    address: '',
    website: '',

    // Step 2: Data PIC
    pic_name: '',
    pic_position: '',
    pic_email: '',
    pic_phone: '',
    password: '',
    password_confirmation: '',

    // Step 3: Dokumen
    nib_file: null,
    npwp_file: null,
    company_profile_file: null,
    certificate_file: null,

    // Step 4: Konfirmasi
    terms_agreed: false,
});

const clientErrors = reactive({});

// File state helpers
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
        clientErrors[field + '_file'] = 'Ukuran file tidak boleh melebihi 5 MB.';
        event.target.value = '';
        return;
    }

    const allowed = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
    if (!allowed.includes(file.type)) {
        clientErrors[field + '_file'] = 'Format file harus PDF, JPG, JPEG, atau PNG.';
        event.target.value = '';
        return;
    }

    delete clientErrors[field + '_file'];
    form[field + '_file'] = file;
    fileMeta[field] = {
        name: file.name,
        size: (file.size / 1024 / 1024).toFixed(2) + ' MB',
    };
}

function removeFile(field) {
    form[field + '_file'] = null;
    fileMeta[field] = null;
    delete clientErrors[field + '_file'];
    const input = document.getElementById(field + '_input');
    if (input) input.value = '';
}

function validateStep(currentStep) {
    Object.keys(clientErrors).forEach(key => delete clientErrors[key]);
    let isValid = true;

    if (currentStep === 1) {
        if (!form.company_name.trim()) {
            clientErrors.company_name = 'Nama perusahaan wajib diisi.';
            isValid = false;
        }
        if (!form.business_type) {
            clientErrors.business_type = 'Bentuk badan usaha wajib dipilih.';
            isValid = false;
        }
        if (!form.npwp.trim()) {
            clientErrors.npwp = 'Nomor NPWP wajib diisi.';
            isValid = false;
        }
        if (!form.nib.trim()) {
            clientErrors.nib = 'Nomor NIB wajib diisi.';
            isValid = false;
        }
        if (!form.company_email.trim()) {
            clientErrors.company_email = 'Email perusahaan wajib diisi.';
            isValid = false;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.company_email)) {
            clientErrors.company_email = 'Format email perusahaan tidak valid.';
            isValid = false;
        }
        if (!form.company_phone.trim()) {
            clientErrors.company_phone = 'Nomor telepon perusahaan wajib diisi.';
            isValid = false;
        }
        if (!form.address.trim()) {
            clientErrors.address = 'Alamat perusahaan wajib diisi.';
            isValid = false;
        }
    } else if (currentStep === 2) {
        if (!form.pic_name.trim()) {
            clientErrors.pic_name = 'Nama lengkap PIC wajib diisi.';
            isValid = false;
        }
        if (!form.pic_position.trim()) {
            clientErrors.pic_position = 'Jabatan PIC wajib diisi.';
            isValid = false;
        }
        if (!form.pic_email.trim()) {
            clientErrors.pic_email = 'Email PIC untuk login wajib diisi.';
            isValid = false;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.pic_email)) {
            clientErrors.pic_email = 'Format email PIC tidak valid.';
            isValid = false;
        }
        if (!form.pic_phone.trim()) {
            clientErrors.pic_phone = 'Nomor telepon PIC wajib diisi.';
            isValid = false;
        }
        if (!form.password) {
            clientErrors.password = 'Password wajib diisi minimal 8 karakter.';
            isValid = false;
        } else if (form.password.length < 8) {
            clientErrors.password = 'Password minimal terdiri dari 8 karakter.';
            isValid = false;
        }
        if (form.password !== form.password_confirmation) {
            clientErrors.password_confirmation = 'Konfirmasi password tidak cocok.';
            isValid = false;
        }
    } else if (currentStep === 3) {
        if (!form.nib_file) {
            clientErrors.nib_file = 'Dokumen NIB wajib diunggah.';
            isValid = false;
        }
        if (!form.npwp_file) {
            clientErrors.npwp_file = 'Dokumen NPWP wajib diunggah.';
            isValid = false;
        }
    }

    return isValid;
}

function nextStep() {
    if (validateStep(step.value)) {
        step.value++;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}

function prevStep() {
    if (step.value > 1) {
        step.value--;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}

function submit() {
    if (!form.terms_agreed) {
        clientErrors.terms_agreed = 'Anda harus menyetujui syarat & ketentuan sebelum mengirimkan pendaftaran.';
        return;
    }
    delete clientErrors.terms_agreed;

    form.post('/vendor-registration', {
        forceFormData: true,
        onError: () => {
            // Loncat ke step tempat error pertama berada
            const stepOf = {
                company_name: 1, business_type: 1, npwp: 1, nib: 1, company_email: 1, company_phone: 1, address: 1, website: 1,
                pic_name: 2, pic_position: 2, pic_email: 2, pic_phone: 2, password: 2,
                nib_file: 3, npwp_file: 3,
            };
            const key = Object.keys(form.errors).find((k) => stepOf[k] !== undefined);
            if (key) step.value = stepOf[key];
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },
    });
}
</script>

<template>
    <Head title="Registrasi Vendor Mandiri" />
    <div class="grid min-h-screen lg:grid-cols-[1.1fr_1.9fr]">
        <!-- Kolom Kiri: Branding & Petunjuk -->
        <section class="relative hidden flex-col justify-between overflow-hidden bg-sidebar p-10 lg:flex xl:p-12 border-r border-line">
            <div>
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-ink/10 bg-peach">
                        <SipbarangSymbol :size="28" />
                    </span>
                    <div>
                        <p class="font-serif text-2xl leading-none">SiPBarang</p>
                        <p class="mt-1 text-[11px] tracking-[0.12em] text-muted uppercase">Sistem Pengadaan Barang</p>
                    </div>
                </div>

                <div class="mt-12">
                    <p class="text-[11px] font-semibold tracking-[0.16em] text-terracotta uppercase">Mitra Vendor SiPBarang</p>
                    <h1 class="mt-3 font-serif text-3xl leading-[1.15] text-ink xl:text-4xl">
                        Bergabung Menjadi Rekanan Vendor Terpercaya
                    </h1>
                    <p class="mt-4 text-sm leading-relaxed text-muted">
                        Daftarkan perusahaan Anda secara mandiri untuk berpartisipasi dalam proses pengadaan barang yang transparan, terintegrasi, dan efisien.
                    </p>
                </div>

                <!-- Alur Tahapan -->
                <div class="mt-10 space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-semibold"
                            :class="step >= 1 ? 'bg-terracotta text-ivory' : 'border border-line bg-cream text-muted'">1</div>
                        <div>
                            <p class="text-xs font-semibold text-ink">Data Perusahaan</p>
                            <p class="text-[11px] text-muted">Profil legalitas dan kontak resmi perusahaan</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-semibold"
                            :class="step >= 2 ? 'bg-terracotta text-ivory' : 'border border-line bg-cream text-muted'">2</div>
                        <div>
                            <p class="text-xs font-semibold text-ink">Penanggung Jawab (PIC)</p>
                            <p class="text-[11px] text-muted">Informasi akun login pengelola portal vendor</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-semibold"
                            :class="step >= 3 ? 'bg-terracotta text-ivory' : 'border border-line bg-cream text-muted'">3</div>
                        <div>
                            <p class="text-xs font-semibold text-ink">Unggah Dokumen</p>
                            <p class="text-[11px] text-muted">Berkas NIB, NPWP, dan profil penunjang</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-semibold"
                            :class="step >= 4 ? 'bg-terracotta text-ivory' : 'border border-line bg-cream text-muted'">4</div>
                        <div>
                            <p class="text-xs font-semibold text-ink">Konfirmasi & Kirim</p>
                            <p class="text-[11px] text-muted">Pemeriksaan ringkasan dan persetujuan</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 border-t border-line/70 pt-4 text-xs text-muted flex items-center justify-between">
                <span>Sudah punya akun vendor?</span>
                <Link href="/login" class="font-semibold text-terracotta hover:underline">Masuk di sini &rarr;</Link>
            </div>
        </section>

        <!-- Kolom Kanan: Multi-step Form -->
        <section class="flex flex-col justify-between bg-cream px-5 py-8 sm:px-10 lg:px-12 xl:px-16 overflow-y-auto">
            <div class="mx-auto w-full max-w-2xl">
                <!-- Mobile Header -->
                <div class="mb-6 flex items-center justify-between lg:hidden">
                    <div class="flex items-center gap-2">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-ink/10 bg-peach">
                            <SipbarangSymbol :size="22" />
                        </span>
                        <span class="font-serif text-lg font-bold">SiPBarang</span>
                    </div>
                    <Link href="/login" class="text-xs font-semibold text-terracotta hover:underline">Masuk</Link>
                </div>

                <!-- Progress Header -->
                <div class="mb-8">
                    <div class="flex items-center justify-between text-xs font-semibold tracking-wider text-muted uppercase">
                        <span>Langkah {{ step }} dari 4</span>
                        <span class="text-terracotta">
                            {{ step === 1 ? 'Data Perusahaan' : step === 2 ? 'Penanggung Jawab' : step === 3 ? 'Dokumen Legalitas' : 'Konfirmasi Akhir' }}
                        </span>
                    </div>
                    <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-line/60">
                        <div class="h-full bg-terracotta transition-all duration-300" :style="{ width: `${(step / 4) * 100}%` }" />
                    </div>
                </div>

                <!-- Form Card -->
                <div class="rounded-2xl border border-line bg-ivory p-6 shadow-sm sm:p-8">
                    <!-- ============================================== -->
                    <!-- STEP 1: DATA PERUSAHAAN -->
                    <!-- ============================================== -->
                    <div v-show="step === 1" class="space-y-4">
                        <div>
                            <h2 class="text-xl font-serif text-ink">Informasi Perusahaan</h2>
                            <p class="text-xs text-muted">Lengkapi data identitas dan legalitas perusahaan Anda.</p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <FormField label="Nama Perusahaan" for="company_name" :error="form.errors.company_name || clientErrors.company_name" required>
                                <TextInput id="company_name" v-model="form.company_name" placeholder="Contoh: PT Sumber Makmur Abadi" :error="form.errors.company_name || clientErrors.company_name" />
                            </FormField>

                            <FormField label="Bentuk Badan Usaha" for="business_type" :error="form.errors.business_type || clientErrors.business_type" required>
                                <SelectInput id="business_type" v-model="form.business_type" :options="businessTypes" :error="form.errors.business_type || clientErrors.business_type" />
                            </FormField>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <FormField label="Nomor NPWP" for="npwp" :error="form.errors.npwp || clientErrors.npwp" hint="Format 15-16 digit" required>
                                <TextInput id="npwp" v-model="form.npwp" placeholder="01.234.567.8-901.000" :error="form.errors.npwp || clientErrors.npwp" />
                            </FormField>

                            <FormField label="Nomor Induk Berusaha (NIB)" for="nib" :error="form.errors.nib || clientErrors.nib" hint="13 digit angka NIB OSS" required>
                                <TextInput id="nib" v-model="form.nib" placeholder="1234567890123" :error="form.errors.nib || clientErrors.nib" />
                            </FormField>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <FormField label="Email Resmi Perusahaan" for="company_email" :error="form.errors.company_email || clientErrors.company_email" required>
                                <TextInput id="company_email" v-model="form.company_email" type="email" placeholder="kontak@perusahaan.co.id" :error="form.errors.company_email || clientErrors.company_email" />
                            </FormField>

                            <FormField label="Nomor Telepon Perusahaan" for="company_phone" :error="form.errors.company_phone || clientErrors.company_phone" required>
                                <TextInput id="company_phone" v-model="form.company_phone" placeholder="021-12345678 / 08123456789" :error="form.errors.company_phone || clientErrors.company_phone" />
                            </FormField>
                        </div>

                        <FormField label="Alamat Kantor Lengkap" for="address" :error="form.errors.address || clientErrors.address" required>
                            <TextareaInput id="address" v-model="form.address" placeholder="Jl. Sudirman No. 12, Kelurahan, Kecamatan, Kota, Kode Pos" :error="form.errors.address || clientErrors.address" rows="3" />
                        </FormField>

                        <FormField label="Website Perusahaan (Opsional)" for="website" :error="form.errors.website">
                            <TextInput id="website" v-model="form.website" placeholder="https://www.perusahaan.co.id" :error="form.errors.website" />
                        </FormField>
                    </div>

                    <!-- ============================================== -->
                    <!-- STEP 2: DATA PIC (PENANGGUNG JAWAB) -->
                    <!-- ============================================== -->
                    <div v-show="step === 2" class="space-y-4">
                        <div>
                            <h2 class="text-xl font-serif text-ink">Penanggung Jawab (PIC)</h2>
                            <p class="text-xs text-muted">Akun ini akan digunakan sebagai kredensial login utama portal vendor.</p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <FormField label="Nama Lengkap PIC" for="pic_name" :error="form.errors.pic_name || clientErrors.pic_name" required>
                                <TextInput id="pic_name" v-model="form.pic_name" placeholder="Nama sesuai KTP" :error="form.errors.pic_name || clientErrors.pic_name" />
                            </FormField>

                            <FormField label="Jabatan PIC" for="pic_position" :error="form.errors.pic_position || clientErrors.pic_position" required>
                                <TextInput id="pic_position" v-model="form.pic_position" placeholder="Contoh: Direktur / Sales Manager" :error="form.errors.pic_position || clientErrors.pic_position" />
                            </FormField>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <FormField label="Email Login PIC" for="pic_email" :error="form.errors.pic_email || clientErrors.pic_email" hint="Email aktif untuk verifikasi & login" required>
                                <TextInput id="pic_email" v-model="form.pic_email" type="email" placeholder="pic@perusahaan.co.id" :error="form.errors.pic_email || clientErrors.pic_email" />
                            </FormField>

                            <FormField label="Nomor WhatsApp / HP PIC" for="pic_phone" :error="form.errors.pic_phone || clientErrors.pic_phone" required>
                                <TextInput id="pic_phone" v-model="form.pic_phone" placeholder="081234567890" :error="form.errors.pic_phone || clientErrors.pic_phone" />
                            </FormField>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <FormField label="Password" for="password" :error="form.errors.password || clientErrors.password" hint="Minimal 8 karakter" required>
                                <TextInput id="password" v-model="form.password" type="password" placeholder="••••••••" :error="form.errors.password || clientErrors.password" />
                            </FormField>

                            <FormField label="Konfirmasi Password" for="password_confirmation" :error="form.errors.password_confirmation || clientErrors.password_confirmation" required>
                                <TextInput id="password_confirmation" v-model="form.password_confirmation" type="password" placeholder="••••••••" :error="form.errors.password_confirmation || clientErrors.password_confirmation" />
                            </FormField>
                        </div>
                    </div>

                    <!-- ============================================== -->
                    <!-- STEP 3: DOKUMEN PERUSAHAAN -->
                    <!-- ============================================== -->
                    <div v-show="step === 3" class="space-y-5">
                        <div>
                            <h2 class="text-xl font-serif text-ink">Dokumen Persyaratan</h2>
                            <p class="text-xs text-muted">Unggah berkas legalitas pendukung. Format didukung: PDF, JPG, JPEG, PNG (Maksimal 5 MB per file).</p>
                        </div>

                        <!-- Upload NIB (Wajib) -->
                        <div class="rounded-xl border border-line p-4 transition" :class="form.errors.nib_file || clientErrors.nib_file ? 'border-red-ink/60 bg-red-soft/20' : 'bg-cream/40'">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-sm font-semibold text-ink">Dokumen NIB <span class="text-terracotta">*</span></p>
                                    <p class="text-xs text-muted">Surat Nomor Induk Berusaha dari sistem OSS</p>
                                </div>
                                <span v-if="fileMeta.nib" class="rounded bg-sage px-2 py-0.5 text-[11px] font-medium text-sage-ink">Terpilih</span>
                            </div>

                            <div v-if="fileMeta.nib" class="mt-3 flex items-center justify-between rounded-lg border border-line bg-ivory px-3 py-2 text-xs">
                                <div class="flex items-center gap-2 truncate">
                                    <Icon name="file-text" :size="15" class="text-terracotta shrink-0" />
                                    <span class="truncate font-medium text-ink">{{ fileMeta.nib.name }}</span>
                                    <span class="text-muted text-[11px]">({{ fileMeta.nib.size }})</span>
                                </div>
                                <button type="button" @click="removeFile('nib')" class="text-red-ink hover:underline text-xs shrink-0 ml-2">Hapus</button>
                            </div>

                            <input id="nib_input" type="file" accept=".pdf,.jpg,.jpeg,.png" class="mt-3 block w-full text-xs text-muted file:mr-3 file:rounded-lg file:border file:border-line file:bg-ivory file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-ink hover:file:bg-peach/50" @change="handleFileUpload('nib', $event)" />
                            <p v-if="form.errors.nib_file || clientErrors.nib_file" class="mt-1 text-xs text-red-ink">{{ form.errors.nib_file || clientErrors.nib_file }}</p>
                        </div>

                        <!-- Upload NPWP (Wajib) -->
                        <div class="rounded-xl border border-line p-4 transition" :class="form.errors.npwp_file || clientErrors.npwp_file ? 'border-red-ink/60 bg-red-soft/20' : 'bg-cream/40'">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-sm font-semibold text-ink">Dokumen NPWP Perusahaan <span class="text-terracotta">*</span></p>
                                    <p class="text-xs text-muted">Kartu atau Surat Keterangan Terdaftar NPWP Badan</p>
                                </div>
                                <span v-if="fileMeta.npwp" class="rounded bg-sage px-2 py-0.5 text-[11px] font-medium text-sage-ink">Terpilih</span>
                            </div>

                            <div v-if="fileMeta.npwp" class="mt-3 flex items-center justify-between rounded-lg border border-line bg-ivory px-3 py-2 text-xs">
                                <div class="flex items-center gap-2 truncate">
                                    <Icon name="file-text" :size="15" class="text-terracotta shrink-0" />
                                    <span class="truncate font-medium text-ink">{{ fileMeta.npwp.name }}</span>
                                    <span class="text-muted text-[11px]">({{ fileMeta.npwp.size }})</span>
                                </div>
                                <button type="button" @click="removeFile('npwp')" class="text-red-ink hover:underline text-xs shrink-0 ml-2">Hapus</button>
                            </div>

                            <input id="npwp_input" type="file" accept=".pdf,.jpg,.jpeg,.png" class="mt-3 block w-full text-xs text-muted file:mr-3 file:rounded-lg file:border file:border-line file:bg-ivory file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-ink hover:file:bg-peach/50" @change="handleFileUpload('npwp', $event)" />
                            <p v-if="form.errors.npwp_file || clientErrors.npwp_file" class="mt-1 text-xs text-red-ink">{{ form.errors.npwp_file || clientErrors.npwp_file }}</p>
                        </div>

                        <!-- Upload Company Profile (Opsional) -->
                        <div class="rounded-xl border border-line bg-cream/30 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-sm font-semibold text-ink">Company Profile <span class="text-muted text-xs font-normal">(Opsional)</span></p>
                                    <p class="text-xs text-muted">Profil portofolio bisnis dan katalog produk/jasa</p>
                                </div>
                                <span v-if="fileMeta.company_profile" class="rounded bg-sage px-2 py-0.5 text-[11px] font-medium text-sage-ink">Terpilih</span>
                            </div>

                            <div v-if="fileMeta.company_profile" class="mt-3 flex items-center justify-between rounded-lg border border-line bg-ivory px-3 py-2 text-xs">
                                <div class="flex items-center gap-2 truncate">
                                    <Icon name="file-text" :size="15" class="text-terracotta shrink-0" />
                                    <span class="truncate font-medium text-ink">{{ fileMeta.company_profile.name }}</span>
                                    <span class="text-muted text-[11px]">({{ fileMeta.company_profile.size }})</span>
                                </div>
                                <button type="button" @click="removeFile('company_profile')" class="text-red-ink hover:underline text-xs shrink-0 ml-2">Hapus</button>
                            </div>

                            <input id="company_profile_input" type="file" accept=".pdf,.jpg,.jpeg,.png" class="mt-3 block w-full text-xs text-muted file:mr-3 file:rounded-lg file:border file:border-line file:bg-ivory file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-ink hover:file:bg-peach/50" @change="handleFileUpload('company_profile', $event)" />
                        </div>

                        <!-- Upload Sertifikat Lainnya (Opsional) -->
                        <div class="rounded-xl border border-line bg-cream/30 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-sm font-semibold text-ink">Sertifikat / Dokumen Pendukung <span class="text-muted text-xs font-normal">(Opsional)</span></p>
                                    <p class="text-xs text-muted">ISO, sertifikat keagenan, izin edar, atau akreditasi</p>
                                </div>
                                <span v-if="fileMeta.certificate" class="rounded bg-sage px-2 py-0.5 text-[11px] font-medium text-sage-ink">Terpilih</span>
                            </div>

                            <div v-if="fileMeta.certificate" class="mt-3 flex items-center justify-between rounded-lg border border-line bg-ivory px-3 py-2 text-xs">
                                <div class="flex items-center gap-2 truncate">
                                    <Icon name="file-text" :size="15" class="text-terracotta shrink-0" />
                                    <span class="truncate font-medium text-ink">{{ fileMeta.certificate.name }}</span>
                                    <span class="text-muted text-[11px]">({{ fileMeta.certificate.size }})</span>
                                </div>
                                <button type="button" @click="removeFile('certificate')" class="text-red-ink hover:underline text-xs shrink-0 ml-2">Hapus</button>
                            </div>

                            <input id="certificate_input" type="file" accept=".pdf,.jpg,.jpeg,.png" class="mt-3 block w-full text-xs text-muted file:mr-3 file:rounded-lg file:border file:border-line file:bg-ivory file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-ink hover:file:bg-peach/50" @change="handleFileUpload('certificate', $event)" />
                        </div>
                    </div>

                    <!-- ============================================== -->
                    <!-- STEP 4: KONFIRMASI & RINGKASAN -->
                    <!-- ============================================== -->
                    <div v-show="step === 4" class="space-y-6">
                        <div>
                            <h2 class="text-xl font-serif text-ink">Periksa Ringkasan Pendaftaran</h2>
                            <p class="text-xs text-muted">Pastikan seluruh data dan dokumen yang Anda masukkan sudah benar sebelum dikirimkan.</p>
                        </div>

                        <!-- Ringkasan Perusahaan -->
                        <div class="rounded-xl border border-line bg-cream/30 p-4">
                            <div class="flex items-center justify-between border-b border-line/60 pb-2">
                                <span class="text-xs font-semibold tracking-wider text-muted uppercase">Data Perusahaan</span>
                                <button type="button" @click="step = 1" class="text-xs font-medium text-terracotta hover:underline">Edit</button>
                            </div>
                            <div class="mt-3 grid gap-2 text-xs sm:grid-cols-2">
                                <div><span class="text-muted">Nama:</span> <strong class="text-ink">{{ form.company_name }}</strong></div>
                                <div><span class="text-muted">Badan Usaha:</span> <strong class="text-ink">{{ form.business_type }}</strong></div>
                                <div><span class="text-muted">NPWP:</span> <span class="font-mono text-ink">{{ form.npwp }}</span></div>
                                <div><span class="text-muted">NIB:</span> <span class="font-mono text-ink">{{ form.nib }}</span></div>
                                <div><span class="text-muted">Email:</span> <span class="text-ink">{{ form.company_email }}</span></div>
                                <div><span class="text-muted">Telepon:</span> <span class="text-ink">{{ form.company_phone }}</span></div>
                                <div class="sm:col-span-2"><span class="text-muted">Alamat:</span> <span class="text-ink">{{ form.address }}</span></div>
                                <div v-if="form.website" class="sm:col-span-2"><span class="text-muted">Website:</span> <span class="text-ink">{{ form.website }}</span></div>
                            </div>
                        </div>

                        <!-- Ringkasan PIC -->
                        <div class="rounded-xl border border-line bg-cream/30 p-4">
                            <div class="flex items-center justify-between border-b border-line/60 pb-2">
                                <span class="text-xs font-semibold tracking-wider text-muted uppercase">Penanggung Jawab (PIC)</span>
                                <button type="button" @click="step = 2" class="text-xs font-medium text-terracotta hover:underline">Edit</button>
                            </div>
                            <div class="mt-3 grid gap-2 text-xs sm:grid-cols-2">
                                <div><span class="text-muted">Nama PIC:</span> <strong class="text-ink">{{ form.pic_name }}</strong></div>
                                <div><span class="text-muted">Jabatan:</span> <span class="text-ink">{{ form.pic_position }}</span></div>
                                <div><span class="text-muted">Email Login:</span> <span class="text-ink font-semibold">{{ form.pic_email }}</span></div>
                                <div><span class="text-muted">Telepon / WA:</span> <span class="text-ink">{{ form.pic_phone }}</span></div>
                            </div>
                        </div>

                        <!-- Ringkasan Dokumen -->
                        <div class="rounded-xl border border-line bg-cream/30 p-4">
                            <div class="flex items-center justify-between border-b border-line/60 pb-2">
                                <span class="text-xs font-semibold tracking-wider text-muted uppercase">Dokumen Persyaratan</span>
                                <button type="button" @click="step = 3" class="text-xs font-medium text-terracotta hover:underline">Edit</button>
                            </div>
                            <div class="mt-3 space-y-1.5 text-xs">
                                <div class="flex items-center justify-between">
                                    <span class="text-muted">Dokumen NIB:</span>
                                    <span class="font-medium text-ink">{{ fileMeta.nib?.name || '—' }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-muted">Dokumen NPWP:</span>
                                    <span class="font-medium text-ink">{{ fileMeta.npwp?.name || '—' }}</span>
                                </div>
                                <div v-if="fileMeta.company_profile" class="flex items-center justify-between">
                                    <span class="text-muted">Company Profile:</span>
                                    <span class="font-medium text-ink">{{ fileMeta.company_profile.name }}</span>
                                </div>
                                <div v-if="fileMeta.certificate" class="flex items-center justify-between">
                                    <span class="text-muted">Sertifikat Pendukung:</span>
                                    <span class="font-medium text-ink">{{ fileMeta.certificate.name }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Checkbox Persetujuan -->
                        <div class="pt-2">
                            <label class="flex cursor-pointer items-start gap-3 text-xs text-ink">
                                <input v-model="form.terms_agreed" type="checkbox" class="mt-0.5 h-4 w-4 rounded border-line text-terracotta accent-terracotta shrink-0" />
                                <span>
                                    Saya menyatakan dengan sebenarnya bahwa data dan dokumen yang saya unggah adalah sah, benar, dan dapat dipertanggungjawabkan. Saya menyetujui seluruh syarat dan ketentuan pendaftaran vendor di SiPBarang.
                                </span>
                            </label>
                            <p v-if="clientErrors.terms_agreed" class="mt-1.5 text-xs text-red-ink font-medium">{{ clientErrors.terms_agreed }}</p>
                        </div>
                    </div>

                    <!-- Banner Error -->
                    <div v-if="Object.keys(form.errors).length" class="mb-4 rounded-lg border border-red-ink/20 bg-red-soft/50 p-3 text-xs text-red-ink">
                        <p class="mb-1 font-semibold">Ada bagian yang perlu diperbaiki:</p>
                        <ul class="list-disc space-y-0.5 pl-4">
                            <li v-for="(msg, key) in form.errors" :key="key">{{ msg }}</li>
                        </ul>
                    </div>

                    <!-- Navigation Buttons -->
                    <div class="mt-8 flex items-center justify-between border-t border-line/70 pt-6">
                        <Btn v-if="step > 1" type="button" variant="secondary" @click="prevStep" :disabled="form.processing">
                            &larr; Kembali
                        </Btn>
                        <div v-else>
                            <Link href="/login" class="text-xs text-muted hover:text-ink">Batal & Kembali ke Login</Link>
                        </div>

                        <Btn v-if="step < 4" type="button" variant="primary" @click="nextStep">
                            Lanjut &rarr;
                        </Btn>
                        <Btn v-else type="button" variant="terracotta" @click="submit" :disabled="form.processing">
                            {{ form.processing ? 'Mengirim pendaftaran…' : 'Kirim Pendaftaran' }}
                            <Icon v-if="!form.processing" name="check" :size="16" />
                        </Btn>
                    </div>
                </div>

                <!-- Footer Support -->
                <div class="mt-6 text-center text-xs text-muted">
                    Membutuhkan bantuan teknis? Hubungi tim pengadaan kami melalui portal bantuan.
                </div>
            </div>
        </section>
    </div>
</template>
