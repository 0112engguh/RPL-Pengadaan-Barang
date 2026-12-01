<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import ArtLine from '@/Components/ArtLine.vue';
import Btn from '@/Components/Btn.vue';
import FormField from '@/Components/FormField.vue';
import TextInput from '@/Components/TextInput.vue';
import Icon from '@/Components/Icon.vue';
import SipbarangSymbol from '@/Components/SipbarangSymbol.vue';

const form = useForm({ email: '', password: '', remember: false });

const demos = [
    { role: 'Staff / Unit Kerja', email: 'staff@sipbarang.local' },
    { role: 'Approver / Manajer', email: 'approver@sipbarang.local' },
    { role: 'Staff Pengadaan', email: 'procurement@sipbarang.local' },
    { role: 'Vendor / Supplier', email: 'vendor@sipbarang.local' },
    { role: 'Super Admin', email: 'admin@sipbarang.local' },
];

function fill(email) {
    form.email = email;
    form.password = 'password';
}

function submit() {
    form.post('/login', { onFinish: () => form.reset('password') });
}
</script>

<template>
    <Head title="Masuk" />
    <div class="grid min-h-screen lg:grid-cols-[1.05fr_1fr]">
        <section class="relative hidden flex-col justify-between overflow-hidden bg-sidebar p-10 lg:flex xl:p-14">
            <div class="flex items-center gap-3">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-ink/10 bg-peach">
                    <SipbarangSymbol :size="28" />
                </span>
                <div>
                    <p class="font-serif text-2xl leading-none">SiPBarang</p>
                    <p class="mt-1 text-[11px] tracking-[0.12em] text-muted uppercase">Sistem Pengadaan Barang</p>
                </div>
            </div>

            <div class="max-w-xl">
                <p class="text-[11px] font-semibold tracking-[0.16em] text-terracotta uppercase">Dari permintaan ke penerimaan</p>
                <h1 class="mt-4 font-serif text-4xl leading-[1.1] text-ink xl:text-5xl">
                    Pengadaan yang rapi,<br />tercatat, dan mudah ditelusuri.
                </h1>
                <p class="mt-5 max-w-md text-sm leading-relaxed text-muted">
                    Satu alur untuk pengajuan unit kerja, persetujuan manajer, penerbitan PO, konfirmasi vendor, hingga penerimaan dan retur barang.
                </p>
                <ArtLine variant="hero" class="mt-8 h-56 w-auto" />
            </div>

            <p class="text-xs text-muted">© {{ new Date().getFullYear() }} SiPBarang · Dibuat untuk kerja pengadaan sehari-hari.</p>
        </section>

        <section class="flex items-center justify-center bg-cream px-5 py-10 sm:px-10">
            <div class="w-full max-w-md">
                <div class="mb-8 flex items-center gap-3 lg:hidden">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-ink/10 bg-peach">
                        <SipbarangSymbol :size="24" />
                    </span>
                    <p class="font-serif text-xl">SiPBarang</p>
                </div>

                <h2 class="text-3xl text-ink">Selamat datang kembali</h2>
                <p class="mt-2 text-sm text-muted">Masuk dengan akun yang diberikan admin untuk melanjutkan.</p>

                <form class="mt-8 space-y-4" @submit.prevent="submit">
                    <FormField label="Email" for="email" :error="form.errors.email" required>
                        <TextInput id="email" v-model="form.email" type="email" autocomplete="username" placeholder="nama@perusahaan.local" :error="form.errors.email" />
                    </FormField>
                    <FormField label="Password" for="password" :error="form.errors.password" required>
                        <TextInput id="password" v-model="form.password" type="password" autocomplete="current-password" placeholder="••••••••" :error="form.errors.password" />
                    </FormField>

                    <label class="flex cursor-pointer items-center gap-2.5 text-sm text-muted">
                        <input v-model="form.remember" type="checkbox" class="h-4 w-4 rounded border-line text-terracotta accent-terracotta" />
                        Ingat saya di perangkat ini
                    </label>

                    <Btn type="submit" block :disabled="form.processing" size="lg">
                        {{ form.processing ? 'Memeriksa akun…' : 'Masuk' }}
                        <Icon v-if="!form.processing" name="arrow-right" :size="16" />
                    </Btn>
                </form>

                <div class="mt-6 rounded-2xl border border-line/80 bg-peach/30 p-4 text-center">
                    <p class="text-sm text-ink">
                        Ingin menjadi mitra vendor di SiPBarang?
                    </p>
                    <div class="mt-2 flex items-center justify-center gap-3 text-xs">
                        <a href="/vendor-registration" class="font-semibold text-terracotta hover:underline">
                            Daftar Sekarang &rarr;
                        </a>
                        <span class="text-muted">·</span>
                        <a href="/vendor-registration/status" class="text-muted hover:text-ink hover:underline">
                            Cek Status Pendaftaran
                        </a>
                    </div>
                </div>

                <div class="mt-8 rounded-2xl border border-line bg-ivory/70 p-4">
                    <p class="text-[11px] font-semibold tracking-[0.12em] text-muted uppercase">Akun demo</p>
                    <p class="mt-1 text-xs text-muted">Klik salah satu untuk mengisi email. Password semua akun: <span class="font-semibold text-ink">password</span></p>
                    <div class="mt-3 flex flex-wrap gap-1.5">
                        <button
                            v-for="demo in demos"
                            :key="demo.email"
                            type="button"
                            class="rounded-lg border border-line bg-cream/60 px-2.5 py-1.5 text-[11px] font-medium text-ink transition hover:border-terracotta/50 hover:bg-peach/50"
                            @click="fill(demo.email)"
                        >
                            {{ demo.role }}
                        </button>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>
