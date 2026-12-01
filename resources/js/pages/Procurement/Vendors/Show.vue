<script setup>
import { computed, ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import SectionCard from '@/Components/SectionCard.vue';
import DataTable from '@/Components/DataTable.vue';
import Btn from '@/Components/Btn.vue';
import Icon from '@/Components/Icon.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import ConfirmDialog from '@/Components/ConfirmDialog.vue';
import { rupiah } from '@/lib/status';

const props = defineProps({
    vendor: { type: Object, required: true },
    purchaseOrders: { type: Array, default: () => [] },
    routePrefix: { type: String, default: 'procurement' },
});

const base = computed(() => `/${props.routePrefix}/vendors`);

const confirmToggle = ref(false);
const confirmDelete = ref(false);
const processing = ref(false);

const columns = [
    { label: 'No. PO' },
    { label: 'No. PR' },
    { label: 'Nilai' },
    { label: 'Status' },
    { label: 'Tanggal' },
    { label: 'Aksi', class: 'text-right' },
];

function toggle() {
    processing.value = true;
    router.post(`${base.value}/${props.vendor.id}/toggle`, {}, {
        preserveScroll: true,
        onFinish: () => {
            processing.value = false;
            confirmToggle.value = false;
        },
    });
}

function destroy() {
    processing.value = true;
    router.delete(`${base.value}/${props.vendor.id}`, {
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
            :title="vendor.name"
            :subtitle="`Kode vendor ${vendor.code}`"
            eyebrow="Detail vendor"
            :back="base"
        >
            <template #actions>
                <Btn :href="`${base}/${vendor.id}/edit`" variant="secondary">
                    <Icon name="edit" :size="16" />
                    Ubah
                </Btn>
                <Btn variant="secondary" @click="confirmToggle = true">
                    <Icon :name="vendor.is_active ? 'x' : 'check'" :size="16" />
                    {{ vendor.is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                </Btn>
                <Btn variant="danger" :disabled="vendor.purchase_orders_count > 0" @click="confirmDelete = true">
                    <Icon name="trash" :size="16" />
                    Hapus
                </Btn>
            </template>
        </PageHeader>

        <div class="grid gap-6 xl:grid-cols-[1fr_1.7fr]">
            <SectionCard title="Informasi vendor" tone="peach">
                <div class="mb-4">
                    <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-[11px] font-semibold" :class="vendor.is_active ? 'border-sage-ink/15 bg-sage text-sage-ink' : 'border-line bg-cream text-muted'">
                        <span class="h-1.5 w-1.5 rounded-full bg-current opacity-70" />
                        {{ vendor.is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
                <dl class="space-y-3 text-sm">
                    <div class="flex items-start justify-between gap-3">
                        <dt class="shrink-0 text-muted">Kode</dt>
                        <dd class="min-w-0 break-words font-medium text-ink">{{ vendor.code }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="shrink-0 text-muted">Kontak</dt>
                        <dd class="min-w-0 break-words text-right text-ink">{{ vendor.contact_person || '—' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="shrink-0 text-muted">Telepon</dt>
                        <dd class="min-w-0 break-words text-right text-ink">{{ vendor.phone || '—' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="shrink-0 text-muted">Email</dt>
                        <dd class="min-w-0 break-words text-right text-ink">{{ vendor.email || '—' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="shrink-0 text-muted">Total PO</dt>
                        <dd class="min-w-0 break-words font-medium text-ink">{{ vendor.purchase_orders_count }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="shrink-0 text-muted">Terdaftar</dt>
                        <dd class="min-w-0 break-words text-right text-ink">{{ vendor.created_at }}</dd>
                    </div>
                </dl>
                <div class="mt-4 border-t border-line/70 pt-3">
                    <p class="text-xs font-semibold tracking-[0.08em] text-muted uppercase">Alamat</p>
                    <p class="mt-1 text-sm leading-relaxed text-ink">{{ vendor.address || 'Belum diisi.' }}</p>
                </div>
                <div v-if="vendor.notes" class="mt-3">
                    <p class="text-xs font-semibold tracking-[0.08em] text-muted uppercase">Catatan</p>
                    <p class="mt-1 text-sm leading-relaxed text-muted">{{ vendor.notes }}</p>
                </div>
            </SectionCard>

            <SectionCard title="Purchase order terakhir" subtitle="Sepuluh PO terakhir untuk vendor ini" :padded="false">
                <template v-if="purchaseOrders.length">
                    <div class="hidden overflow-x-auto sm:block">
                        <DataTable :columns="columns">
                            <tr v-for="po in purchaseOrders" :key="po.id" class="transition hover:bg-peach/20">
                                <td class="px-4 py-3.5 font-medium whitespace-nowrap text-ink">{{ po.po_number }}</td>
                                <td class="px-4 py-3.5 text-muted">{{ po.pr_number }}</td>
                                <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ rupiah(po.total_amount) }}</td>
                                <td class="px-4 py-3.5"><StatusBadge :status="po.status" /></td>
                                <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ po.created_at }}</td>
                                <td class="px-4 py-3.5 text-right">
                                    <Link :href="`/procurement/purchase-orders/${po.id}`" class="text-xs font-semibold text-terracotta hover:underline">Detail</Link>
                                </td>
                            </tr>
                        </DataTable>
                    </div>
                    <ul class="space-y-3 p-5 sm:hidden">
                        <li v-for="po in purchaseOrders" :key="po.id" class="rounded-xl border border-line bg-cream/40 p-4 text-sm">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="font-medium text-ink">{{ po.po_number }}</p>
                                    <p class="mt-0.5 text-xs text-muted">{{ po.pr_number }}</p>
                                </div>
                                <StatusBadge :status="po.status" />
                            </div>
                            <div class="mt-3 flex items-center justify-between gap-3 border-t border-line/70 pt-3 max-sm:flex-wrap">
                                <span class="min-w-0 font-medium text-ink">{{ rupiah(po.total_amount) }}</span>
                                <div class="flex items-center gap-3 max-sm:ml-auto">
                                    <span class="text-xs text-muted">{{ po.created_at }}</span>
                                    <Link :href="`/procurement/purchase-orders/${po.id}`" class="text-xs font-semibold text-terracotta hover:underline">Detail</Link>
                                </div>
                            </div>
                        </li>
                    </ul>
                </template>
                <p v-else class="px-5 py-10 text-center text-sm text-muted">Belum ada purchase order untuk vendor ini.</p>
            </SectionCard>
        </div>

        <ConfirmDialog
            v-model="confirmToggle"
            :title="vendor.is_active ? 'Nonaktifkan vendor?' : 'Aktifkan vendor?'"
            :message="vendor.is_active
                ? 'Vendor nonaktif tidak akan muncul saat pembuatan purchase order.'
                : 'Vendor akan kembali tersedia untuk dipilih pada purchase order.'"
            :confirm-label="vendor.is_active ? 'Nonaktifkan' : 'Aktifkan'"
            :danger="vendor.is_active"
            :processing="processing"
            @confirm="toggle"
        />
        <ConfirmDialog
            v-model="confirmDelete"
            title="Hapus vendor?"
            message="Vendor akan dihapus permanen. Vendor yang memiliki PO atau akun pengguna tidak dapat dihapus."
            confirm-label="Ya, hapus"
            danger
            :processing="processing"
            @confirm="destroy"
        />
    </AppLayout>
</template>
