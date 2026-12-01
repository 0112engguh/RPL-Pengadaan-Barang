<script setup>
import { ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import SectionCard from '@/Components/SectionCard.vue';
import FormField from '@/Components/FormField.vue';
import TextInput from '@/Components/TextInput.vue';
import TextareaInput from '@/Components/TextareaInput.vue';
import Btn from '@/Components/Btn.vue';
import Icon from '@/Components/Icon.vue';
import Pagination from '@/Components/Pagination.vue';
import Modal from '@/Components/Modal.vue';
import ConfirmDialog from '@/Components/ConfirmDialog.vue';

const props = defineProps({
    tab: { type: String, default: 'categories' },
    categories: { type: Object, default: null },
    units: { type: Object, default: null },
    workUnits: { type: Object, default: null },
});

const tab = ref(props.tab);
const tabs = [
    { key: 'categories', label: 'Kategori Barang' },
    { key: 'units', label: 'Satuan' },
    { key: 'workUnits', label: 'Unit Kerja' },
];

function selectTab(key) {
    tab.value = key;
    router.get('/admin/master-data', { tab: key }, { preserveState: true, preserveScroll: true });
}

const categoryForm = useForm({ code: '', name: '', description: '', is_active: true });
const unitForm = useForm({ code: '', name: '', symbol: '' });
const workUnitForm = useForm({ code: '', name: '', description: '', is_active: true });

const editTarget = ref(null);
const editForm = useForm({ code: '', name: '', description: '', symbol: '', is_active: true });

const deleteTarget = ref(null);
const deleting = ref(false);

function saveCategory() {
    categoryForm.post('/admin/categories', { preserveScroll: true, onSuccess: () => categoryForm.reset() });
}

function saveUnit() {
    unitForm.post('/admin/units', { preserveScroll: true, onSuccess: () => unitForm.reset() });
}

function saveWorkUnit() {
    workUnitForm.post('/admin/work-units', { preserveScroll: true, onSuccess: () => workUnitForm.reset() });
}

function openEdit(type, row) {
    editTarget.value = { type, id: row.id };
    editForm.code = row.code;
    editForm.name = row.name;
    editForm.description = row.description || '';
    editForm.symbol = row.symbol || '';
    editForm.is_active = row.is_active ?? true;
    editForm.clearErrors();
}

function submitEdit() {
    const url = editTarget.value.type === 'categories'
        ? `/admin/categories/${editTarget.value.id}`
        : editTarget.value.type === 'units'
            ? `/admin/units/${editTarget.value.id}`
            : `/admin/work-units/${editTarget.value.id}`;

    editForm.put(url, {
        preserveScroll: true,
        onSuccess: () => (editTarget.value = null),
    });
}

function confirmDelete(type, row) {
    deleteTarget.value = { type, id: row.id, name: row.name };
}

function destroy() {
    const url = deleteTarget.value.type === 'categories'
        ? `/admin/categories/${deleteTarget.value.id}`
        : deleteTarget.value.type === 'units'
            ? `/admin/units/${deleteTarget.value.id}`
            : `/admin/work-units/${deleteTarget.value.id}`;

    deleting.value = true;
    router.delete(url, {
        preserveScroll: true,
        onFinish: () => {
            deleting.value = false;
            deleteTarget.value = null;
        },
    });
}
</script>

<template>
    <AppLayout>
        <PageHeader
            title="Master Data"
            subtitle="Kelola kategori barang, satuan, dan unit kerja yang dipakai di seluruh aplikasi."
            eyebrow="Super admin"
        />

        <div class="mb-6 inline-flex flex-wrap rounded-xl border border-line bg-ivory p-1">
            <button
                v-for="item in tabs"
                :key="item.key"
                type="button"
                class="rounded-lg px-3.5 py-2 text-xs font-medium transition"
                :class="tab === item.key ? 'bg-ink text-ivory' : 'text-muted hover:text-ink'"
                @click="selectTab(item.key)"
            >
                {{ item.label }}
            </button>
        </div>

        <template v-if="tab === 'categories'">
            <SectionCard title="Tambah kategori" class="mb-6">
                <form class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 lg:items-end" @submit.prevent="saveCategory">
                    <FormField label="Kode" :error="categoryForm.errors.code" required>
                        <TextInput v-model="categoryForm.code" placeholder="KAT-01" :error="categoryForm.errors.code" />
                    </FormField>
                    <FormField label="Nama kategori" :error="categoryForm.errors.name" required>
                        <TextInput v-model="categoryForm.name" placeholder="Alat Tulis Kantor" :error="categoryForm.errors.name" />
                    </FormField>
                    <FormField label="Deskripsi" :error="categoryForm.errors.description">
                        <TextInput v-model="categoryForm.description" placeholder="Opsional" :error="categoryForm.errors.description" />
                    </FormField>
                    <div class="flex gap-2">
                        <Btn type="submit" :disabled="categoryForm.processing">{{ categoryForm.processing ? 'Menyimpan…' : 'Tambah' }}</Btn>
                    </div>
                </form>
            </SectionCard>

            <SectionCard title="Daftar kategori" :padded="false">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[640px] text-left text-sm">
                        <thead>
                            <tr class="border-b border-line bg-cream/40">
                                <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Kode</th>
                                <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Nama</th>
                                <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Deskripsi</th>
                                <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Barang</th>
                                <th class="px-5 py-3 text-right text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line/80">
                            <tr v-for="category in categories?.data" :key="category.id">
                                <td class="px-5 py-3.5 font-medium whitespace-nowrap text-ink">{{ category.code }}</td>
                                <td class="px-5 py-3.5 text-ink">{{ category.name }}</td>
                                <td class="max-w-xs truncate px-5 py-3.5 text-muted">{{ category.description || '—' }}</td>
                                <td class="px-5 py-3.5 text-muted">{{ category.items_count }}</td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="flex justify-end gap-3">
                                        <button type="button" class="text-xs font-medium text-muted hover:text-ink" @click="openEdit('categories', category)">Edit</button>
                                        <button type="button" class="text-xs font-semibold text-red-ink hover:underline" @click="confirmDelete('categories', category)">Hapus</button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!categories?.data.length"><td colspan="5" class="px-5 py-10 text-center text-sm text-muted">Belum ada kategori.</td></tr>
                        </tbody>
                    </table>
                </div>
                <Pagination v-if="categories" :paginator="categories" />
            </SectionCard>
        </template>

        <template v-else-if="tab === 'units'">
            <SectionCard title="Tambah satuan" class="mb-6">
                <form class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 lg:items-end" @submit.prevent="saveUnit">
                    <FormField label="Kode" :error="unitForm.errors.code" required>
                        <TextInput v-model="unitForm.code" placeholder="PCS" :error="unitForm.errors.code" />
                    </FormField>
                    <FormField label="Nama satuan" :error="unitForm.errors.name" required>
                        <TextInput v-model="unitForm.name" placeholder="Pieces" :error="unitForm.errors.name" />
                    </FormField>
                    <FormField label="Simbol" :error="unitForm.errors.symbol" required>
                        <TextInput v-model="unitForm.symbol" placeholder="pcs" :error="unitForm.errors.symbol" />
                    </FormField>
                    <div class="flex gap-2">
                        <Btn type="submit" :disabled="unitForm.processing">{{ unitForm.processing ? 'Menyimpan…' : 'Tambah' }}</Btn>
                    </div>
                </form>
            </SectionCard>

            <SectionCard title="Daftar satuan" :padded="false">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[520px] text-left text-sm">
                        <thead>
                            <tr class="border-b border-line bg-cream/40">
                                <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Kode</th>
                                <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Nama</th>
                                <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Simbol</th>
                                <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Barang</th>
                                <th class="px-5 py-3 text-right text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line/80">
                            <tr v-for="unit in units?.data" :key="unit.id">
                                <td class="px-5 py-3.5 font-medium whitespace-nowrap text-ink">{{ unit.code }}</td>
                                <td class="px-5 py-3.5 text-ink">{{ unit.name }}</td>
                                <td class="px-5 py-3.5 text-muted">{{ unit.symbol }}</td>
                                <td class="px-5 py-3.5 text-muted">{{ unit.items_count }}</td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="flex justify-end gap-3">
                                        <button type="button" class="text-xs font-medium text-muted hover:text-ink" @click="openEdit('units', unit)">Edit</button>
                                        <button type="button" class="text-xs font-semibold text-red-ink hover:underline" @click="confirmDelete('units', unit)">Hapus</button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!units?.data.length"><td colspan="5" class="px-5 py-10 text-center text-sm text-muted">Belum ada satuan.</td></tr>
                        </tbody>
                    </table>
                </div>
                <Pagination v-if="units" :paginator="units" />
            </SectionCard>
        </template>

        <template v-else>
            <SectionCard title="Tambah unit kerja" class="mb-6">
                <form class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 lg:items-end" @submit.prevent="saveWorkUnit">
                    <FormField label="Kode" :error="workUnitForm.errors.code" required>
                        <TextInput v-model="workUnitForm.code" placeholder="UK-01" :error="workUnitForm.errors.code" />
                    </FormField>
                    <FormField label="Nama unit" :error="workUnitForm.errors.name" required>
                        <TextInput v-model="workUnitForm.name" placeholder="Bagian Umum" :error="workUnitForm.errors.name" />
                    </FormField>
                    <FormField label="Deskripsi" :error="workUnitForm.errors.description">
                        <TextInput v-model="workUnitForm.description" placeholder="Opsional" :error="workUnitForm.errors.description" />
                    </FormField>
                    <div class="flex gap-2">
                        <Btn type="submit" :disabled="workUnitForm.processing">{{ workUnitForm.processing ? 'Menyimpan…' : 'Tambah' }}</Btn>
                    </div>
                </form>
            </SectionCard>

            <SectionCard title="Daftar unit kerja" :padded="false">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[640px] text-left text-sm">
                        <thead>
                            <tr class="border-b border-line bg-cream/40">
                                <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Kode</th>
                                <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Nama</th>
                                <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Deskripsi</th>
                                <th class="px-5 py-3 text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Pengguna</th>
                                <th class="px-5 py-3 text-right text-[11px] font-semibold tracking-[0.08em] text-muted uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line/80">
                            <tr v-for="workUnit in workUnits?.data" :key="workUnit.id">
                                <td class="px-5 py-3.5 font-medium whitespace-nowrap text-ink">{{ workUnit.code }}</td>
                                <td class="px-5 py-3.5 text-ink">{{ workUnit.name }}</td>
                                <td class="max-w-xs truncate px-5 py-3.5 text-muted">{{ workUnit.description || '—' }}</td>
                                <td class="px-5 py-3.5 text-muted">{{ workUnit.users_count }}</td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="flex justify-end gap-3">
                                        <button type="button" class="text-xs font-medium text-muted hover:text-ink" @click="openEdit('workUnits', workUnit)">Edit</button>
                                        <button type="button" class="text-xs font-semibold text-red-ink hover:underline" @click="confirmDelete('workUnits', workUnit)">Hapus</button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!workUnits?.data.length"><td colspan="5" class="px-5 py-10 text-center text-sm text-muted">Belum ada unit kerja.</td></tr>
                        </tbody>
                    </table>
                </div>
                <Pagination v-if="workUnits" :paginator="workUnits" />
            </SectionCard>
        </template>

        <Modal v-model="editTarget" title="Ubah data master">
            <div class="space-y-4">
                <div class="grid gap-4 sm:grid-cols-2">
                    <FormField label="Kode" :error="editForm.errors.code" required>
                        <TextInput v-model="editForm.code" :error="editForm.errors.code" />
                    </FormField>
                    <FormField label="Nama" :error="editForm.errors.name" required>
                        <TextInput v-model="editForm.name" :error="editForm.errors.name" />
                    </FormField>
                </div>
                <FormField v-if="editTarget?.type === 'units'" label="Simbol" :error="editForm.errors.symbol" required>
                    <TextInput v-model="editForm.symbol" :error="editForm.errors.symbol" />
                </FormField>
                <FormField v-else label="Deskripsi" :error="editForm.errors.description">
                    <TextareaInput v-model="editForm.description" :error="editForm.errors.description" />
                </FormField>
                <label v-if="editTarget?.type !== 'units'" class="flex cursor-pointer items-center gap-2.5 text-sm text-ink">
                    <input v-model="editForm.is_active" type="checkbox" class="h-4 w-4 rounded border-line accent-terracotta" />
                    Data aktif
                </label>
            </div>
            <div class="mt-6 flex justify-end gap-2.5">
                <Btn variant="secondary" @click="editTarget = null">Batal</Btn>
                <Btn :disabled="editForm.processing" @click="submitEdit">{{ editForm.processing ? 'Menyimpan…' : 'Simpan perubahan' }}</Btn>
            </div>
        </Modal>

        <ConfirmDialog
            v-model="deleteTarget"
            title="Hapus data master?"
            :message="`Data ${deleteTarget?.name || ''} akan dihapus permanen. Data yang masih dipakai transaksi tidak dapat dihapus.`"
            confirm-label="Ya, hapus"
            danger
            :processing="deleting"
            @confirm="destroy"
        />
    </AppLayout>
</template>
