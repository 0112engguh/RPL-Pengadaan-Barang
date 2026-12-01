<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import SectionCard from '@/Components/SectionCard.vue';
import DataTable from '@/Components/DataTable.vue';
import Pagination from '@/Components/Pagination.vue';
import SearchInput from '@/Components/SearchInput.vue';
import SelectInput from '@/Components/SelectInput.vue';
import Btn from '@/Components/Btn.vue';
import EmptyState from '@/Components/EmptyState.vue';
import Icon from '@/Components/Icon.vue';
import { useFilters } from '@/lib/filters';

const props = defineProps({
    vendors: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
    routePrefix: { type: String, default: 'procurement' },
});

const base = computed(() => `/${props.routePrefix}/vendors`);

const { filters, apply, reset } = useFilters({ q: props.filters.q || '', status: props.filters.status || '' });

const statusOptions = [
    { value: 'active', label: 'Aktif' },
    { value: 'inactive', label: 'Nonaktif' },
];

const columns = [
    { label: 'Kode' },
    { label: 'Nama Vendor' },
    { label: 'Kontak' },
    { label: 'Telepon' },
    { label: 'PO' },
    { label: 'Status' },
    { label: 'Aksi', class: 'text-right' },
];
</script>

<template>
    <AppLayout>
        <PageHeader
            title="Vendor & Supplier"
            subtitle="Kelola data vendor yang dapat menerima purchase order."
            eyebrow="Staff pengadaan"
        >
            <template #actions>
                <Btn :href="`${base}/create`">
                    <Icon name="plus" :size="16" />
                    Tambah Vendor
                </Btn>
            </template>
        </PageHeader>

        <SectionCard :padded="false">
            <form class="flex flex-col gap-3 border-b border-line/80 p-4 sm:flex-row sm:items-center" @submit.prevent="apply(base)">
                <div class="sm:max-w-xs sm:flex-1">
                    <SearchInput v-model="filters.q" placeholder="Cari nama, kode, atau kontak…" @search="apply(base)" />
                </div>
                <div class="sm:w-44">
                    <SelectInput v-model="filters.status" :options="statusOptions" placeholder="Semua status" />
                </div>
                <div class="flex gap-2">
                    <Btn type="submit" variant="secondary">Terapkan</Btn>
                    <Btn type="button" variant="ghost" @click="reset(base)">Reset</Btn>
                </div>
            </form>

            <EmptyState
                v-if="!vendors.data.length"
                title="Belum ada vendor"
                message="Tambahkan vendor terlebih dahulu agar purchase order dapat diterbitkan."
                art="empty"
            >
                <Btn :href="`${base}/create`" size="sm">Tambah vendor</Btn>
            </EmptyState>

            <template v-else>
                <DataTable :columns="columns">
                    <tr v-for="vendor in vendors.data" :key="vendor.id" class="transition hover:bg-peach/20">
                        <td class="px-4 py-3.5 font-medium whitespace-nowrap text-ink">{{ vendor.code }}</td>
                        <td class="px-4 py-3.5 text-ink">{{ vendor.name }}</td>
                        <td class="px-4 py-3.5 text-muted">{{ vendor.contact_person || '—' }}</td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ vendor.phone || '—' }}</td>
                        <td class="px-4 py-3.5 text-muted">{{ vendor.purchase_orders_count }}</td>
                        <td class="px-4 py-3.5">
                            <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-[11px] font-semibold" :class="vendor.is_active ? 'border-sage-ink/15 bg-sage text-sage-ink' : 'border-line bg-cream text-muted'">
                                <span class="h-1.5 w-1.5 rounded-full bg-current opacity-70" />
                                {{ vendor.is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            <div class="flex items-center justify-end gap-2.5">
                                <Link :href="`${base}/${vendor.id}`" class="text-xs font-semibold text-terracotta hover:underline">Detail</Link>
                                <Link :href="`${base}/${vendor.id}/edit`" class="text-xs font-medium text-muted hover:text-ink">Edit</Link>
                            </div>
                        </td>
                    </tr>
                </DataTable>
                <Pagination :paginator="vendors" />
            </template>
        </SectionCard>
    </AppLayout>
</template>
