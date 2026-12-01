<script setup>
import { computed, ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import SectionCard from '@/Components/SectionCard.vue';
import Btn from '@/Components/Btn.vue';
import Icon from '@/Components/Icon.vue';
import ConfirmDialog from '@/Components/ConfirmDialog.vue';
import { rupiah } from '@/lib/status';

const props = defineProps({
    item: { type: Object, required: true },
    routePrefix: { type: String, default: 'procurement' },
});

const base = computed(() => `/${props.routePrefix}/items`);

const confirmToggle = ref(false);
const confirmDelete = ref(false);
const processing = ref(false);

function toggle() {
    processing.value = true;
    router.post(`${base.value}/${props.item.id}/toggle`, {}, {
        preserveScroll: true,
        onFinish: () => {
            processing.value = false;
            confirmToggle.value = false;
        },
    });
}

function destroy() {
    processing.value = true;
    router.delete(`${base.value}/${props.item.id}`, {
        onFinish: () => {
            processing.value = false;
            confirmDelete.value = false;
        },
    });
}
</script>

<template>
    <AppLayout>
        <PageHeader
            :title="item.name"
            :subtitle="`Kode barang ${item.code}`"
            eyebrow="Detail barang"
            :back="base"
        >
            <template #actions>
                <Btn :href="`${base}/${item.id}/edit`" variant="secondary">
                    <Icon name="edit" :size="16" />
                    Ubah
                </Btn>
                <Btn variant="secondary" @click="confirmToggle = true">
                    <Icon :name="item.is_active ? 'x' : 'check'" :size="16" />
                    {{ item.is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                </Btn>
                <Btn variant="danger" :disabled="item.pr_usage > 0 || item.po_usage > 0" @click="confirmDelete = true">
                    <Icon name="trash" :size="16" />
                    Hapus
                </Btn>
            </template>
        </PageHeader>

        <div class="grid gap-6 xl:grid-cols-[1.2fr_1fr]">
            <SectionCard title="Informasi barang" tone="peach">
                <div class="mb-4">
                    <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-[11px] font-semibold" :class="item.is_active ? 'border-sage-ink/15 bg-sage text-sage-ink' : 'border-line bg-cream text-muted'">
                        <span class="h-1.5 w-1.5 rounded-full bg-current opacity-70" />
                        {{ item.is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
                <dl class="space-y-3 text-sm">
                    <div class="flex items-start justify-between gap-3">
                        <dt class="shrink-0 text-muted">Kode</dt>
                        <dd class="min-w-0 break-words font-medium text-ink">{{ item.code }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="shrink-0 text-muted">Kategori</dt>
                        <dd class="min-w-0 break-words text-right text-ink">{{ item.category || '—' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="shrink-0 text-muted">Satuan</dt>
                        <dd class="min-w-0 break-words text-right text-ink">{{ item.unit_name }} ({{ item.unit }})</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="shrink-0 text-muted">Harga terakhir</dt>
                        <dd class="min-w-0 break-words text-right font-medium text-ink">{{ item.last_price ? rupiah(item.last_price) : '—' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="shrink-0 text-muted">Terdaftar</dt>
                        <dd class="min-w-0 break-words text-right text-ink">{{ item.created_at }}</dd>
                    </div>
                </dl>
                <div class="mt-4 border-t border-line/70 pt-3">
                    <p class="text-xs font-semibold tracking-[0.08em] text-muted uppercase">Deskripsi</p>
                    <p class="mt-1 text-sm leading-relaxed text-ink">{{ item.description || 'Belum ada deskripsi.' }}</p>
                </div>
            </SectionCard>

            <SectionCard title="Penggunaan barang" tone="cream">
                <div class="grid grid-cols-2 gap-4">
                    <div class="rounded-xl border border-line/80 bg-ivory p-4 text-center">
                        <p class="font-serif text-3xl text-ink">{{ item.pr_usage }}</p>
                        <p class="mt-1 text-xs text-muted">Baris pada PR</p>
                    </div>
                    <div class="rounded-xl border border-line/80 bg-ivory p-4 text-center">
                        <p class="font-serif text-3xl text-ink">{{ item.po_usage }}</p>
                        <p class="mt-1 text-xs text-muted">Baris pada PO</p>
                    </div>
                </div>
                <p class="mt-4 text-xs leading-relaxed text-muted">
                    Barang yang sudah dipakai dalam transaksi tidak dapat dihapus, hanya dinonaktifkan agar riwayat tetap utuh.
                </p>
            </SectionCard>
        </div>

        <ConfirmDialog
            v-model="confirmToggle"
            :title="item.is_active ? 'Nonaktifkan barang?' : 'Aktifkan barang?'"
            :message="item.is_active
                ? 'Barang nonaktif tidak akan muncul pada form pengajuan baru.'
                : 'Barang akan kembali tersedia untuk diajukan unit kerja.'"
            :confirm-label="item.is_active ? 'Nonaktifkan' : 'Aktifkan'"
            :danger="item.is_active"
            :processing="processing"
            @confirm="toggle"
        />
        <ConfirmDialog
            v-model="confirmDelete"
            title="Hapus barang?"
            message="Barang akan dihapus permanen. Barang yang sudah dipakai dalam PR atau PO tidak dapat dihapus."
            confirm-label="Ya, hapus"
            danger
            :processing="processing"
            @confirm="destroy"
        />
    </AppLayout>
</template>
