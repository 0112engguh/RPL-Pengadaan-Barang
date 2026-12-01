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
import { rupiah } from '@/lib/status';
import { useFilters } from '@/lib/filters';

const props = defineProps({
    items: { type: Object, required: true },
    categories: { type: Array, default: () => [] },
    filters: { type: Object, default: () => ({}) },
    routePrefix: { type: String, default: 'procurement' },
});

const base = computed(() => `/${props.routePrefix}/items`);

const { filters, apply, reset } = useFilters({
    q: props.filters.q || '',
    category: props.filters.category || '',
    status: props.filters.status || '',
});

const categoryOptions = computed(() => props.categories.map((category) => ({ value: String(category.id), label: category.name })));
const statusOptions = [
    { value: 'active', label: 'Aktif' },
    { value: 'inactive', label: 'Nonaktif' },
];

const columns = [
    { label: 'Kode' },
    { label: 'Nama Barang' },
    { label: 'Kategori' },
    { label: 'Satuan' },
    { label: 'Harga Terakhir' },
    { label: 'Status' },
    { label: 'Aksi', class: 'text-right' },
];
</script>

<template>
    <AppLayout>
        <PageHeader
            title="Master Barang"
            subtitle="Katalog barang yang dapat dipilih pada pengajuan dan purchase order."
            eyebrow="Staff pengadaan"
        >
            <template #actions>
                <Btn :href="`${base}/create`">
                    <Icon name="plus" :size="16" />
                    Tambah Barang
                </Btn>
            </template>
        </PageHeader>

        <SectionCard :padded="false">
            <form class="flex flex-col gap-3 border-b border-line/80 p-4 lg:flex-row lg:items-center" @submit.prevent="apply(base)">
                <div class="lg:max-w-xs lg:flex-1">
                    <SearchInput v-model="filters.q" placeholder="Cari nama atau kode barang…" @search="apply(base)" />
                </div>
                <div class="lg:w-48">
                    <SelectInput v-model="filters.category" :options="categoryOptions" placeholder="Semua kategori" />
                </div>
                <div class="lg:w-40">
                    <SelectInput v-model="filters.status" :options="statusOptions" placeholder="Semua status" />
                </div>
                <div class="flex gap-2">
                    <Btn type="submit" variant="secondary">Terapkan</Btn>
                    <Btn type="button" variant="ghost" @click="reset(base)">Reset</Btn>
                </div>
            </form>

            <EmptyState
                v-if="!items.data.length"
                title="Belum ada barang"
                message="Tambahkan barang ke katalog agar unit kerja dapat mengajukannya."
                art="empty"
            >
                <Btn :href="`${base}/create`" size="sm">Tambah barang</Btn>
            </EmptyState>

            <template v-else>
                <DataTable :columns="columns">
                    <tr v-for="item in items.data" :key="item.id" class="transition hover:bg-peach/20">
                        <td class="px-4 py-3.5 font-medium whitespace-nowrap text-ink">{{ item.code }}</td>
                        <td class="px-4 py-3.5 text-ink">{{ item.name }}</td>
                        <td class="px-4 py-3.5 text-muted">{{ item.category?.name || '—' }}</td>
                        <td class="px-4 py-3.5 text-muted">{{ item.unit_of_measure?.symbol || '—' }}</td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-muted">{{ item.last_price ? rupiah(item.last_price) : '—' }}</td>
                        <td class="px-4 py-3.5">
                            <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-[11px] font-semibold" :class="item.is_active ? 'border-sage-ink/15 bg-sage text-sage-ink' : 'border-line bg-cream text-muted'">
                                <span class="h-1.5 w-1.5 rounded-full bg-current opacity-70" />
                                {{ item.is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            <div class="flex items-center justify-end gap-2.5">
                                <Link :href="`${base}/${item.id}`" class="text-xs font-semibold text-terracotta hover:underline">Detail</Link>
                                <Link :href="`${base}/${item.id}/edit`" class="text-xs font-medium text-muted hover:text-ink">Edit</Link>
                            </div>
                        </td>
                    </tr>
                </DataTable>
                <Pagination :paginator="items" />
            </template>
        </SectionCard>
    </AppLayout>
</template>
