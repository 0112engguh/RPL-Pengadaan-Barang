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
import StatusBadge from '@/Components/StatusBadge.vue';
import Btn from '@/Components/Btn.vue';
import EmptyState from '@/Components/EmptyState.vue';
import Icon from '@/Components/Icon.vue';
import { useFilters } from '@/lib/filters';

const props = defineProps({
    registrations: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
    statuses: { type: Object, default: () => ({}) },
});

const { filters, apply, reset } = useFilters({
    q: props.filters.q || '',
    status: props.filters.status || '',
    date_from: props.filters.date_from || '',
    date_to: props.filters.date_to || '',
});

const statusOptions = computed(() => [
    { value: '', label: 'Semua Status Pendaftaran' },
    ...Object.entries(props.statuses).map(([value, label]) => ({ value, label })),
]);

const columns = [
    { label: 'No. Registrasi' },
    { label: 'Nama Perusahaan' },
    { label: 'Email Perusahaan' },
    { label: 'Nama PIC' },
    { label: 'Tgl Pendaftaran' },
    { label: 'Status' },
    { label: 'Aksi', class: 'text-right' },
];
</script>

<template>
    <AppLayout>
        <PageHeader
            title="Manajemen Registrasi Vendor"
            subtitle="Tinjau, setujui, minta revisi, atau tolak pendaftaran mandiri calon rekanan vendor."
            eyebrow="Super admin"
        >
            <template #actions>
                <Btn href="/admin/vendors" variant="secondary">
                    <Icon name="building" :size="16" />
                    Daftar Vendor Aktif
                </Btn>
            </template>
        </PageHeader>

        <SectionCard :padded="false">
            <!-- Filter Bar -->
            <form
                class="flex flex-col gap-3 border-b border-line/80 p-4 lg:flex-row lg:items-center"
                @submit.prevent="apply('/admin/vendor-management')"
            >
                <div class="lg:w-72">
                    <SearchInput
                        v-model="filters.q"
                        placeholder="Cari nama perusahaan, no reg, PIC…"
                        @search="apply('/admin/vendor-management')"
                    />
                </div>

                <div class="lg:w-56">
                    <SelectInput
                        v-model="filters.status"
                        :options="statusOptions"
                        @change="apply('/admin/vendor-management')"
                    />
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <input
                        v-model="filters.date_from"
                        type="date"
                        class="h-11 rounded-xl border border-line bg-ivory px-3 text-xs text-ink focus:border-terracotta focus:outline-none"
                        title="Dari tanggal"
                        @change="apply('/admin/vendor-management')"
                    />
                    <span class="text-xs text-muted">s/d</span>
                    <input
                        v-model="filters.date_to"
                        type="date"
                        class="h-11 rounded-xl border border-line bg-ivory px-3 text-xs text-ink focus:border-terracotta focus:outline-none"
                        title="Sampai tanggal"
                        @change="apply('/admin/vendor-management')"
                    />
                </div>

                <div class="flex items-center gap-2 lg:ml-auto">
                    <Btn type="submit" variant="primary" size="md">
                        Filter
                    </Btn>
                    <Btn type="button" variant="ghost" size="md" @click="reset('/admin/vendor-management')">
                        Reset
                    </Btn>
                </div>
            </form>

            <!-- Table -->
            <EmptyState
                v-if="!registrations.data.length"
                title="Tidak ada pendaftaran vendor"
                message="Belum ada data pendaftaran yang sesuai dengan filter pencarian Anda."
                art="empty"
            />

            <DataTable v-else :columns="columns">
                <tr v-for="reg in registrations.data" :key="reg.id" class="transition hover:bg-peach/20">
                    <td class="px-4 py-3.5 font-mono text-xs font-semibold whitespace-nowrap text-ink">
                        {{ reg.registration_number }}
                    </td>
                    <td class="px-4 py-3.5">
                        <p class="font-medium text-ink">{{ reg.company_name }}</p>
                        <p class="text-[11px] text-muted">{{ reg.business_type }}</p>
                    </td>
                    <td class="px-4 py-3.5 text-xs text-muted">
                        {{ reg.company_email }}
                    </td>
                    <td class="px-4 py-3.5 text-xs">
                        <p class="font-medium text-ink">{{ reg.pic_name }}</p>
                        <p class="text-[11px] text-muted">{{ reg.pic_email }}</p>
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap text-xs text-muted">
                        {{ reg.created_at }}
                    </td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        <StatusBadge :status="reg.status" :label="reg.status_label" />
                        <span v-if="!reg.is_email_verified" class="block text-[10px] text-amber-ink font-medium mt-0.5">
                            Email belum verif
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-right whitespace-nowrap">
                        <Link
                            :href="`/admin/vendor-management/${reg.id}`"
                            class="inline-flex items-center gap-1 rounded-lg border border-line bg-ivory px-2.5 py-1.5 text-xs font-semibold text-ink transition hover:border-terracotta/60 hover:bg-peach/40"
                        >
                            <Icon name="eye" :size="14" />
                            Detail & Tinjau
                        </Link>
                    </td>
                </tr>
            </DataTable>

            <Pagination :paginator="registrations" />
        </SectionCard>
    </AppLayout>
</template>
