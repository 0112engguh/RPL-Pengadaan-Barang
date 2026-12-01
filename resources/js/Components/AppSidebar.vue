<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import Icon from '@/Components/Icon.vue';
import SipbarangSymbol from '@/Components/SipbarangSymbol.vue';

defineProps({ open: { type: Boolean, default: false } });
defineEmits(['close']);

const page = usePage();
const user = computed(() => page.props.auth?.user);
const path = computed(() => page.url.split('?')[0]);

const menus = {
    staff: [
        { label: 'Dashboard', href: '/staff/dashboard', icon: 'grid' },
        { label: 'Purchase Request', href: '/staff/purchase-requests', icon: 'file-text' },
        { label: 'Riwayat Pengajuan', href: '/staff/history', icon: 'clock' },
    ],
    approver: [
        { label: 'Dashboard', href: '/approver/dashboard', icon: 'grid' },
        { label: 'Menunggu Persetujuan', href: '/approver/purchase-requests', icon: 'clipboard' },
        { label: 'Riwayat Keputusan', href: '/approver/history', icon: 'clock' },
    ],
    procurement: [
        { label: 'Dashboard', href: '/procurement/dashboard', icon: 'grid' },
        { label: 'PR Disetujui', href: '/procurement/purchase-requests', icon: 'clipboard' },
        { label: 'Purchase Order', href: '/procurement/purchase-orders', icon: 'file-text' },
        { label: 'Penerimaan Barang', href: '/procurement/goods-receipts', icon: 'package' },
        { label: 'Retur & Kirim Ulang', href: '/procurement/returns', icon: 'refresh' },
        { label: 'Vendor', href: '/procurement/vendors', icon: 'building' },
        { label: 'Master Barang', href: '/procurement/items', icon: 'box' },
        { label: 'Laporan', href: '/procurement/reports', icon: 'bar-chart' },
    ],
    vendor: [
        { label: 'Dashboard', href: '/vendor/dashboard', icon: 'grid' },
        { label: 'Purchase Order', href: '/vendor/purchase-orders', icon: 'file-text' },
        { label: 'Retur', href: '/vendor/returns', icon: 'refresh' },
        { label: 'Riwayat', href: '/vendor/purchase-orders?history=1', icon: 'clock', query: true },
    ],
    super_admin: [
        { label: 'Dashboard', href: '/admin/dashboard', icon: 'grid' },
        { label: 'Purchase Request', href: '/admin/purchase-requests', icon: 'file-text' },
        { label: 'Purchase Order', href: '/admin/purchase-orders', icon: 'clipboard' },
        { label: 'Penerimaan Barang', href: '/procurement/goods-receipts', icon: 'package' },
        { label: 'Retur', href: '/procurement/returns', icon: 'refresh' },
        { label: 'Vendor', href: '/admin/vendors', icon: 'building' },
        { label: 'Manajemen Vendor', href: '/admin/vendor-management', icon: 'clipboard' },
        { label: 'Master Barang', href: '/admin/items', icon: 'box' },
        { label: 'Laporan', href: '/admin/reports', icon: 'bar-chart' },
        { label: 'Pengguna', href: '/admin/users', icon: 'users' },
        { label: 'Master Data', href: '/admin/master-data', icon: 'layers' },
        { label: 'Pengaturan', href: '/admin/settings', icon: 'settings' },
    ],
};

const menu = computed(() => menus[user.value?.role] || []);
const isHistory = computed(() => page.url.includes('history=1'));

function isActive(item) {
    if (item.query) return isHistory.value && item.href.startsWith('/vendor/purchase-orders');
    if (isHistory.value && item.href === '/vendor/purchase-orders') return false;
    if (item.href === '/staff/dashboard' || item.href === '/approver/dashboard' || item.href === '/procurement/dashboard' || item.href === '/vendor/dashboard' || item.href === '/admin/dashboard') {
        return path.value === item.href;
    }
    return path.value === item.href || path.value.startsWith(item.href + '/');
}
</script>

<template>
    <div v-if="open" class="fixed inset-0 z-30 bg-ink/30 backdrop-blur-[1px] lg:hidden" @click="$emit('close')" />

    <aside
        class="fixed inset-y-0 left-0 z-40 flex w-[264px] flex-col border-r border-line bg-sidebar transition-transform duration-200 lg:translate-x-0"
        :class="open ? 'translate-x-0' : '-translate-x-full'"
    >
        <div class="flex items-center gap-3 px-6 pt-6 pb-5">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-ink/10 bg-peach">
                <SipbarangSymbol :size="28" />
            </span>
            <div class="min-w-0">
                <p class="font-serif text-lg leading-none text-ink lg:text-xl">SiPBarang</p>
                <p class="mt-1 text-[11px] tracking-wide text-muted">Pengadaan Barang</p>
            </div>
            <button type="button" class="ml-auto rounded-lg p-1.5 text-muted hover:bg-cream lg:hidden" aria-label="Tutup menu" @click="$emit('close')">
                <Icon name="x" :size="18" />
            </button>
        </div>

        <div class="mx-5 mb-4 rounded-xl border border-line/80 bg-cream/50 px-3.5 py-2.5">
            <p class="text-[10px] font-semibold tracking-[0.12em] text-muted uppercase">Masuk sebagai</p>
            <p class="mt-1 truncate text-sm font-medium text-ink">{{ user?.role_label }}</p>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto px-3 pb-4">
            <Link
                v-for="item in menu"
                :key="item.label"
                :href="item.href"
                class="group flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm transition"
                :class="isActive(item)
                    ? 'bg-peach font-medium text-ink shadow-[inset_0_0_0_1px_rgba(200,121,85,0.25)]'
                    : 'text-muted hover:bg-cream hover:text-ink'"
                @click="$emit('close')"
            >
                <Icon :name="item.icon" :size="17" :class="isActive(item) ? 'text-terracotta' : 'text-muted group-hover:text-ink'" />
                <span class="truncate">{{ item.label }}</span>
            </Link>
        </nav>

        <div class="border-t border-line/80 p-4">
            <div class="flex items-center gap-3 rounded-xl px-2 py-1.5">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-sage text-sm font-semibold text-sage-ink">
                    {{ user?.name?.charAt(0)?.toUpperCase() }}
                </span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium text-ink">{{ user?.name }}</p>
                    <p class="truncate text-[11px] text-muted">{{ user?.work_unit || user?.vendor || user?.email }}</p>
                </div>
                <Link href="/logout" method="post" as="button" class="rounded-lg p-1.5 text-muted transition hover:bg-red-soft hover:text-red-ink" title="Keluar">
                    <Icon name="logout" :size="17" />
                </Link>
            </div>
        </div>
    </aside>
</template>
