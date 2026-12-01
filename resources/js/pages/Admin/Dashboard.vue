<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { Bar } from 'vue-chartjs';
import {
    BarElement,
    CategoryScale,
    Chart as ChartJS,
    Legend,
    LinearScale,
    Title,
    Tooltip,
} from 'chart.js';
import AppLayout from '@/Layouts/AppLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import StatCard from '@/Components/StatCard.vue';
import SectionCard from '@/Components/SectionCard.vue';
import Btn from '@/Components/Btn.vue';
import Icon from '@/Components/Icon.vue';

ChartJS.register(BarElement, CategoryScale, LinearScale, Title, Tooltip, Legend);

const props = defineProps({
    stats: { type: Object, required: true },
    chart: { type: Object, required: true },
    statusRecap: { type: Array, default: () => [] },
    activities: { type: Array, default: () => [] },
});

const chartData = computed(() => ({
    labels: props.chart.labels,
    datasets: [
        {
            label: 'Purchase Request',
            data: props.chart.pr,
            backgroundColor: '#C87955',
            borderRadius: 5,
            maxBarThickness: 26,
        },
        {
            label: 'Purchase Order',
            data: props.chart.po,
            backgroundColor: '#4F6B45',
            borderRadius: 5,
            maxBarThickness: 26,
        },
    ],
}));

const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            position: 'bottom',
            labels: {
                boxWidth: 9,
                boxHeight: 9,
                usePointStyle: true,
                padding: 18,
                color: '#8B735E',
                font: { family: 'Open Sans', size: 11 },
            },
        },
        tooltip: {
            backgroundColor: '#17130F',
            titleFont: { family: 'Open Sans', size: 12 },
            bodyFont: { family: 'Open Sans', size: 12 },
            padding: 10,
            cornerRadius: 8,
        },
    },
    scales: {
        x: {
            grid: { display: false },
            ticks: { color: '#8B735E', font: { family: 'Open Sans', size: 11 } },
            border: { color: '#E9DDCE' },
        },
        y: {
            beginAtZero: true,
            ticks: { precision: 0, color: '#8B735E', font: { family: 'Open Sans', size: 11 } },
            grid: { color: '#E9DDCE' },
            border: { display: false },
        },
    },
};
</script>

<template>
    <AppLayout>
        <PageHeader
            title="Ringkasan Sistem"
            subtitle="Gambaran menyeluruh aktivitas pengadaan, master data, dan pengguna aplikasi."
            eyebrow="Ruang kerja super admin"
        >
            <template #actions>
                <Btn href="/admin/users" variant="secondary">
                    <Icon name="users" :size="16" />
                    Kelola pengguna
                </Btn>
                <Btn href="/admin/reports">
                    <Icon name="bar-chart" :size="16" />
                    Laporan
                </Btn>
            </template>
        </PageHeader>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <StatCard label="Total PR" :value="stats.total_pr" icon="file-text" href="/admin/purchase-requests" />
            <StatCard label="Menunggu Persetujuan" :value="stats.pending" icon="clock" tone="amber" href="/admin/purchase-requests?status=menunggu_persetujuan" />
            <StatCard label="PO Berjalan" :value="stats.in_process" icon="truck" tone="peach" href="/admin/purchase-orders" />
            <StatCard label="Master Barang" :value="stats.total_items" icon="box" tone="sage" href="/procurement/items" />
        </div>

        <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <StatCard label="Total PO" :value="stats.total_po" icon="clipboard" />
            <StatCard label="Penerimaan" :value="stats.total_gr" icon="package" />
            <StatCard label="Vendor" :value="stats.total_vendors" icon="building" />
            <StatCard label="Pengguna" :value="stats.total_users" icon="users" />
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-[1.6fr_1fr]">
            <SectionCard title="Tren pengadaan" subtitle="Jumlah PR dan PO dalam enam bulan terakhir">
                <div class="h-72">
                    <Bar :data="chartData" :options="chartOptions" />
                </div>
            </SectionCard>

            <SectionCard title="Rekap status PR" subtitle="Distribusi seluruh pengajuan">
                <ul class="space-y-2.5">
                    <li v-for="row in statusRecap" :key="row.status" class="flex items-center justify-between gap-3">
                        <span class="text-sm text-muted">{{ row.label }}</span>
                        <span class="inline-flex min-w-8 items-center justify-center rounded-full border border-line bg-cream/60 px-2 py-0.5 text-xs font-semibold text-ink">
                            {{ row.count }}
                        </span>
                    </li>
                </ul>
            </SectionCard>
        </div>

        <SectionCard class="mt-6" title="Aktivitas terbaru" subtitle="Jejak audit tindakan pengguna">
            <ol v-if="activities.length" class="relative space-y-5 border-l border-line pl-5">
                <li v-for="log in activities" :key="log.id" class="relative">
                    <span class="absolute top-1.5 -left-[1.6rem] h-2.5 w-2.5 rounded-full border-2 border-ivory bg-terracotta" />
                    <p class="text-sm text-ink">{{ log.description }}</p>
                    <p class="mt-0.5 text-xs text-muted">{{ log.user }} · {{ log.time }}</p>
                </li>
            </ol>
            <p v-else class="py-6 text-center text-sm text-muted">Belum ada aktivitas tercatat.</p>
        </SectionCard>
    </AppLayout>
</template>
