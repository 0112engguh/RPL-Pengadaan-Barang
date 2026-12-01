<script setup>
import { ref } from 'vue';
import { useForm, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import SectionCard from '@/Components/SectionCard.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import Modal from '@/Components/Modal.vue';
import Btn from '@/Components/Btn.vue';
import FormField from '@/Components/FormField.vue';
import TextareaInput from '@/Components/TextareaInput.vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    registration: { type: Object, required: true },
});

// Modal states
const showApproveModal = ref(false);
const showRevisionModal = ref(false);
const showRejectModal = ref(false);

// Forms
const approveForm = useForm({});
const revisionForm = useForm({ revision_notes: '' });
const rejectForm = useForm({ rejection_reason: '' });

function submitApprove() {
    approveForm.post(`/admin/vendor-management/${props.registration.id}/approve`, {
        onSuccess: () => {
            showApproveModal.value = false;
        },
    });
}

function submitRevision() {
    revisionForm.post(`/admin/vendor-management/${props.registration.id}/revision`, {
        onSuccess: () => {
            showRevisionModal.value = false;
            revisionForm.reset();
        },
    });
}

function submitReject() {
    rejectForm.post(`/admin/vendor-management/${props.registration.id}/reject`, {
        onSuccess: () => {
            showRejectModal.value = false;
            rejectForm.reset();
        },
    });
}
</script>

<template>
    <AppLayout>
        <PageHeader
            :title="registration.company_name"
            :subtitle="`Nomor Registrasi: ${registration.registration_number} · Terdaftar pada ${registration.created_at}`"
            eyebrow="Tinjauan Pendaftaran Vendor"
            back="/admin/vendor-management"
        >
            <template #actions>
                <div v-if="registration.status !== 'approved' && registration.status !== 'rejected'" class="flex flex-wrap items-center gap-2">
                    <!-- Tombol Approve -->
                    <Btn variant="sage" @click="showApproveModal = true">
                        <Icon name="check" :size="16" />
                        Setujui Pendaftaran
                    </Btn>

                    <!-- Tombol Minta Revisi -->
                    <Btn variant="terracotta" @click="showRevisionModal = true">
                        <Icon name="edit" :size="16" />
                        Minta Revisi
                    </Btn>

                    <!-- Tombol Tolak -->
                    <Btn variant="danger" @click="showRejectModal = true">
                        <Icon name="x" :size="16" />
                        Tolak
                    </Btn>
                </div>
                <div v-else-if="registration.status === 'approved'" class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-xl border border-sage-ink/20 bg-sage px-3 py-1.5 text-xs font-semibold text-sage-ink">
                        <Icon name="check-circle" :size="15" />
                        Vendor Telah Disetujui & Aktif
                    </span>
                    <Link
                        v-if="registration.approved_vendor"
                        :href="`/admin/vendors/${registration.approved_vendor.id}`"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-terracotta hover:underline"
                    >
                        Lihat Data Master Vendor &rarr;
                    </Link>
                </div>
            </template>
        </PageHeader>

        <!-- Status Overview Card -->
        <div class="mb-6 rounded-2xl border border-line bg-ivory p-5 paper-shadow">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <StatusBadge :status="registration.status" :label="registration.status_label" class="px-3 py-1 text-xs" />
                    <span v-if="registration.is_email_verified" class="inline-flex items-center gap-1 text-xs text-sage-ink font-semibold">
                        <Icon name="check-circle" :size="14" />
                        Email PIC Terverifikasi ({{ registration.email_verified_at }})
                    </span>
                    <span v-else class="inline-flex items-center gap-1 text-xs text-amber-ink font-semibold">
                        <Icon name="alert-triangle" :size="14" />
                        Email PIC Belum Diverifikasi
                    </span>
                </div>

                <div v-if="registration.reviewed_by" class="text-xs text-muted">
                    Ditinjau oleh: <strong class="text-ink">{{ registration.reviewed_by }}</strong> ({{ registration.reviewed_at }})
                </div>
            </div>

            <!-- Catatan Revisi / Penolakan jika ada -->
            <div v-if="registration.status === 'revision_required' && registration.revision_notes" class="mt-4 rounded-xl border border-amber-ink/20 bg-amber-soft p-4">
                <p class="text-xs font-bold text-amber-ink">Catatan Revisi Terakhir Dikirim:</p>
                <p class="mt-1 text-xs italic text-ink">"{{ registration.revision_notes }}"</p>
            </div>

            <div v-if="registration.status === 'rejected' && registration.rejection_reason" class="mt-4 rounded-xl border border-red-ink/20 bg-red-soft p-4">
                <p class="text-xs font-bold text-red-ink">Alasan Penolakan:</p>
                <p class="mt-1 text-xs italic text-red-ink">"{{ registration.rejection_reason }}"</p>
            </div>
        </div>

        <!-- Kolom Info Perusahaan & PIC -->
        <div class="grid gap-6 lg:grid-cols-2">
            <!-- Data Perusahaan -->
            <SectionCard title="Data Perusahaan" subtitle="Informasi legalitas dan kontak kantor">
                <dl class="space-y-3 text-xs">
                    <div class="flex justify-between border-b border-line/60 pb-2">
                        <dt class="text-muted">Nama Perusahaan</dt>
                        <dd class="font-bold text-ink">{{ registration.company_name }}</dd>
                    </div>
                    <div class="flex justify-between border-b border-line/60 pb-2">
                        <dt class="text-muted">Bentuk Badan Usaha</dt>
                        <dd class="font-medium text-ink">{{ registration.business_type }}</dd>
                    </div>
                    <div class="flex justify-between border-b border-line/60 pb-2">
                        <dt class="text-muted">Nomor NPWP</dt>
                        <dd class="font-mono font-semibold text-ink">{{ registration.npwp }}</dd>
                    </div>
                    <div class="flex justify-between border-b border-line/60 pb-2">
                        <dt class="text-muted">Nomor Induk Berusaha (NIB)</dt>
                        <dd class="font-mono font-semibold text-ink">{{ registration.nib }}</dd>
                    </div>
                    <div class="flex justify-between border-b border-line/60 pb-2">
                        <dt class="text-muted">Email Perusahaan</dt>
                        <dd class="font-medium text-ink">
                            <a :href="`mailto:${registration.company_email}`" class="text-terracotta hover:underline">{{ registration.company_email }}</a>
                        </dd>
                    </div>
                    <div class="flex justify-between border-b border-line/60 pb-2">
                        <dt class="text-muted">Nomor Telepon</dt>
                        <dd class="font-medium text-ink">{{ registration.company_phone }}</dd>
                    </div>
                    <div v-if="registration.website" class="flex justify-between border-b border-line/60 pb-2">
                        <dt class="text-muted">Website</dt>
                        <dd>
                            <a :href="registration.website" target="_blank" class="text-terracotta hover:underline">{{ registration.website }}</a>
                        </dd>
                    </div>
                    <div class="pt-1">
                        <dt class="text-muted mb-1">Alamat Kantor</dt>
                        <dd class="text-ink leading-relaxed bg-cream/40 p-2.5 rounded-lg border border-line/60">{{ registration.address }}</dd>
                    </div>
                </dl>
            </SectionCard>

            <!-- Data PIC -->
            <SectionCard title="Penanggung Jawab (PIC)" subtitle="Informasi pemegang akun login vendor">
                <dl class="space-y-3 text-xs">
                    <div class="flex justify-between border-b border-line/60 pb-2">
                        <dt class="text-muted">Nama Lengkap</dt>
                        <dd class="font-bold text-ink">{{ registration.pic_name }}</dd>
                    </div>
                    <div class="flex justify-between border-b border-line/60 pb-2">
                        <dt class="text-muted">Jabatan</dt>
                        <dd class="font-medium text-ink">{{ registration.pic_position }}</dd>
                    </div>
                    <div class="flex justify-between border-b border-line/60 pb-2">
                        <dt class="text-muted">Email Login</dt>
                        <dd class="font-semibold text-ink">
                            <a :href="`mailto:${registration.pic_email}`" class="text-terracotta hover:underline">{{ registration.pic_email }}</a>
                        </dd>
                    </div>
                    <div class="flex justify-between border-b border-line/60 pb-2">
                        <dt class="text-muted">Nomor Telepon / WhatsApp</dt>
                        <dd class="font-medium text-ink">{{ registration.pic_phone }}</dd>
                    </div>
                    <div class="flex justify-between border-b border-line/60 pb-2">
                        <dt class="text-muted">Status Verifikasi Email</dt>
                        <dd>
                            <span v-if="registration.is_email_verified" class="text-sage-ink font-semibold">
                                Terverifikasi
                            </span>
                            <span v-else class="text-amber-ink font-semibold">
                                Belum Diverifikasi
                            </span>
                        </dd>
                    </div>
                    <div v-if="registration.approved_user" class="rounded-xl border border-line bg-cream/40 p-3 mt-3">
                        <p class="font-semibold text-ink text-xs">Akun Portal Terhubung:</p>
                        <p class="text-muted text-[11px] mt-0.5">{{ registration.approved_user.name }} ({{ registration.approved_user.email }})</p>
                    </div>
                </dl>
            </SectionCard>
        </div>

        <!-- Dokumen Persyaratan -->
        <SectionCard class="mt-6" title="Dokumen Persyaratan" subtitle="Berkas legalitas pendukung yang dapat diunduh & diverifikasi">
            <div class="grid gap-4 sm:grid-cols-2">
                <div v-for="doc in registration.documents" :key="doc.id" class="flex items-center justify-between rounded-xl border border-line bg-cream/30 p-4">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-peach/60 text-ink">
                            <Icon name="file-text" :size="20" />
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-xs font-bold text-ink">{{ doc.type_label }}</p>
                            <p class="truncate text-[11px] text-muted">{{ doc.file_name }}</p>
                            <p class="text-[10px] text-muted">{{ doc.file_size }}</p>
                        </div>
                    </div>
                    <a
                        :href="doc.download_url"
                        class="shrink-0 inline-flex items-center gap-1.5 rounded-lg border border-line bg-ivory px-3 py-1.5 text-xs font-semibold text-ink transition hover:border-terracotta/60 hover:bg-peach/40"
                    >
                        <Icon name="download" :size="14" />
                        Unduh
                    </a>
                </div>
            </div>
        </SectionCard>

        <!-- Riwayat Pemeriksaan -->
        <SectionCard class="mt-6" title="Riwayat Pemeriksaan & Status" subtitle="Kronologi perubahan status pendaftaran">
            <div class="relative pl-6 space-y-6 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-line">
                <div v-for="hist in registration.histories" :key="hist.id" class="relative">
                    <span class="absolute -left-6 top-1 flex h-4 w-4 items-center justify-center rounded-full bg-terracotta ring-4 ring-ivory" />
                    <div>
                        <div class="flex items-baseline gap-2">
                            <p class="text-xs font-bold text-ink">{{ hist.action_label }}</p>
                            <span class="text-[11px] text-muted">· {{ hist.created_at }}</span>
                        </div>
                        <p class="text-xs text-muted mt-0.5">Oleh: {{ hist.user_name }}</p>
                        <p v-if="hist.note" class="mt-1.5 text-xs text-ink bg-cream/50 rounded-lg p-2.5 border border-line/60">
                            {{ hist.note }}
                        </p>
                    </div>
                </div>
            </div>
        </SectionCard>

        <!-- ============================================================== -->
        <!-- MODAL KONFIRMASI APPROVE -->
        <!-- ============================================================== -->
        <Modal
            v-model="showApproveModal"
            title="Setujui Pendaftaran Vendor"
            description="Konfirmasi persetujuan pendaftaran rekanan vendor."
            max-width="md"
        >
            <div class="space-y-3 text-xs text-muted leading-relaxed">
                <p>Tindakan ini akan:</p>
                <ul class="list-disc pl-5 space-y-1 text-ink">
                    <li>Mengubah status pendaftaran menjadi <strong>Disetujui (Approved)</strong>.</li>
                    <li>Membuat entitas baru pada data <strong>Master Vendor</strong>.</li>
                    <li>Membuat akun login dengan role <strong>vendor</strong> untuk PIC ({{ registration.pic_email }}).</li>
                    <li>Mengirimkan email notifikasi persetujuan ke vendor.</li>
                </ul>
            </div>

            <div class="mt-6 flex justify-end gap-2.5">
                <Btn variant="secondary" :disabled="approveForm.processing" @click="showApproveModal = false">
                    Batal
                </Btn>
                <Btn variant="sage" :disabled="approveForm.processing" @click="submitApprove">
                    {{ approveForm.processing ? 'Memproses persetujuan…' : 'Ya, Setujui & Aktifkan Vendor' }}
                </Btn>
            </div>
        </Modal>

        <!-- ============================================================== -->
        <!-- MODAL MINTA REVISI -->
        <!-- ============================================================== -->
        <Modal
            v-model="showRevisionModal"
            title="Minta Perbaikan / Revisi Data"
            description="Kirimkan catatan bagian data atau dokumen yang harus diperbaiki oleh vendor."
            max-width="md"
        >
            <form @submit.prevent="submitRevision" class="space-y-4">
                <FormField
                    label="Catatan Revisi"
                    for="rev_notes"
                    :error="revisionForm.errors.revision_notes"
                    hint="Tuliskan secara jelas poin-poin yang perlu diperbaiki"
                    required
                >
                    <TextareaInput
                        id="rev_notes"
                        v-model="revisionForm.revision_notes"
                        placeholder="Contoh: Mohon unggah ulang dokumen NIB dengan file yang lebih jelas/terbaca dan sesuaikan nama PIC sesuai identitas resmi."
                        rows="4"
                        :error="revisionForm.errors.revision_notes"
                    />
                </FormField>

                <div class="flex justify-end gap-2.5 pt-2">
                    <Btn variant="secondary" :disabled="revisionForm.processing" @click="showRevisionModal = false">
                        Batal
                    </Btn>
                    <Btn type="submit" variant="terracotta" :disabled="revisionForm.processing">
                        {{ revisionForm.processing ? 'Mengirim permintaan…' : 'Kirim Permintaan Revisi' }}
                    </Btn>
                </div>
            </form>
        </Modal>

        <!-- ============================================================== -->
        <!-- MODAL TOLAK -->
        <!-- ============================================================== -->
        <Modal
            v-model="showRejectModal"
            title="Tolak Pendaftaran Vendor"
            description="Pendaftaran yang ditolak tidak akan dapat mengakses portal vendor SiPBarang."
            max-width="md"
        >
            <form @submit.prevent="submitReject" class="space-y-4">
                <FormField
                    label="Alasan Penolakan"
                    for="rej_reason"
                    :error="rejectForm.errors.rejection_reason"
                    hint="Alasan penolakan akan dikirimkan ke email vendor"
                    required
                >
                    <TextareaInput
                        id="rej_reason"
                        v-model="rejectForm.rejection_reason"
                        placeholder="Contoh: Dokumen legalitas tidak valid atau bidang usaha tidak sesuai dengan kebutuhan pengadaan SiPBarang."
                        rows="4"
                        :error="rejectForm.errors.rejection_reason"
                    />
                </FormField>

                <div class="flex justify-end gap-2.5 pt-2">
                    <Btn variant="secondary" :disabled="rejectForm.processing" @click="showRejectModal = false">
                        Batal
                    </Btn>
                    <Btn type="submit" variant="danger" :disabled="rejectForm.processing">
                        {{ rejectForm.processing ? 'Memproses penolakan…' : 'Tolak Pendaftaran' }}
                    </Btn>
                </div>
            </form>
        </Modal>
    </AppLayout>
</template>
