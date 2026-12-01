<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    paginator: { type: Object, required: true },
});
</script>

<template>
    <div
        v-if="paginator.total > 0"
        class="flex flex-col gap-3 border-t border-line px-4 py-4 text-sm text-muted sm:flex-row sm:items-center sm:justify-between"
    >
        <p>
            Menampilkan
            <span class="font-medium text-ink">{{ paginator.from || 0 }}–{{ paginator.to || 0 }}</span>
            dari <span class="font-medium text-ink">{{ paginator.total }}</span> data
        </p>

        <div v-if="paginator.last_page > 1" class="flex flex-wrap items-center gap-1.5">
            <template v-for="(link, index) in paginator.links" :key="index">
                <Link
                    v-if="link.url"
                    :href="link.url"
                    preserve-scroll
                    class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border px-2.5 text-xs font-medium transition"
                    :class="link.active
                        ? 'border-ink bg-ink text-ivory'
                        : 'border-line bg-ivory text-ink hover:border-terracotta/60 hover:bg-peach/40'"
                >
                    <span v-if="link.label.includes('Previous')">Sebelumnya</span>
                    <span v-else-if="link.label.includes('Next')">Berikutnya</span>
                    <span v-else>{{ link.label }}</span>
                </Link>
                <span
                    v-else
                    class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-line bg-ivory px-2.5 text-xs text-muted/40"
                >
                    <span v-if="link.label.includes('Previous')">Sebelumnya</span>
                    <span v-else-if="link.label.includes('Next')">Berikutnya</span>
                    <span v-else>{{ link.label }}</span>
                </span>
            </template>
        </div>
    </div>
</template>
