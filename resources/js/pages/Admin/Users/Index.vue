<script setup>
import { computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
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
    users: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
    roles: { type: Object, default: () => ({}) },
});

const { filters, apply, reset } = useFilters({ q: props.filters.q || '', role: props.filters.role || '' });
const roleOptions = computed(() => Object.entries(props.roles).map(([value, label]) => ({ value, label })));

const columns = [
    { label: 'Nama' },
    { label: 'Email' },
    { label: 'Role' },
    { label: 'Unit / Vendor' },
    { label: 'Status' },
    { label: 'Aksi', class: 'text-right' },
];

function toggle(user) {
    router.post(`/admin/users/${user.id}/toggle`, {}, { preserveScroll: true });
}
</script>

<template>
    <AppLayout>
        <PageHeader
            title="Manajemen Pengguna"
            subtitle="Atur akun, peran, unit kerja, dan akses vendor."
            eyebrow="Super admin"
        >
            <template #actions>
                <Btn href="/admin/users/create">
                    <Icon name="plus" :size="16" />
                    Tambah Pengguna
                </Btn>
            </template>
        </PageHeader>

        <SectionCard :padded="false">
            <form class="flex flex-col gap-3 border-b border-line/80 p-4 sm:flex-row sm:items-center" @submit.prevent="apply('/admin/users')">
                <div class="sm:max-w-xs sm:flex-1">
                    <SearchInput v-model="filters.q" placeholder="Cari nama atau email…" @search="apply('/admin/users')" />
                </div>
                <div class="sm:w-56">
                    <SelectInput v-model="filters.role" :options="roleOptions" placeholder="Semua role" />
                </div>
                <div class="flex gap-2">
                    <Btn type="submit" variant="secondary">Terapkan</Btn>
                    <Btn type="button" variant="ghost" @click="reset('/admin/users')">Reset</Btn>
                </div>
            </form>

            <EmptyState v-if="!users.data.length" title="Belum ada pengguna" message="Tambahkan akun untuk setiap peran yang terlibat." art="empty">
                <Btn href="/admin/users/create" size="sm">Tambah pengguna</Btn>
            </EmptyState>

            <template v-else>
                <DataTable :columns="columns">
                    <tr v-for="user in users.data" :key="user.id" class="transition hover:bg-peach/20">
                        <td class="px-4 py-3.5 font-medium whitespace-nowrap text-ink">{{ user.name }}</td>
                        <td class="px-4 py-3.5 text-muted">{{ user.email }}</td>
                        <td class="px-4 py-3.5 text-ink">{{ roles[user.role] }}</td>
                        <td class="px-4 py-3.5 text-muted">{{ user.work_unit?.name || user.vendor?.name || '—' }}</td>
                        <td class="px-4 py-3.5">
                            <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-[11px] font-semibold" :class="user.is_active ? 'border-sage-ink/15 bg-sage text-sage-ink' : 'border-line bg-cream text-muted'">
                                <span class="h-1.5 w-1.5 rounded-full bg-current opacity-70" />
                                {{ user.is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            <div class="flex items-center justify-end gap-3">
                                <Link :href="`/admin/users/${user.id}/edit`" class="text-xs font-medium text-muted hover:text-ink">Edit</Link>
                                <button type="button" class="text-xs font-semibold text-terracotta hover:underline" @click="toggle(user)">
                                    {{ user.is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </div>
                        </td>
                    </tr>
                </DataTable>
                <Pagination :paginator="users" />
            </template>
        </SectionCard>
    </AppLayout>
</template>
