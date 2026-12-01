<script setup>
defineProps({
    label: { type: String, default: 'Memuat data…' },
    rows: { type: Number, default: 4 },
});
</script>

<template>
    <div class="space-y-3" role="status" aria-live="polite">
        <div v-for="row in rows" :key="row" class="flex items-center gap-4 rounded-xl border border-line/70 bg-ivory px-4 py-4">
            <div class="h-9 w-9 shrink-0 animate-pulse rounded-lg bg-cream" />
            <div class="flex-1 space-y-2">
                <div class="h-2.5 w-2/5 animate-pulse rounded-full bg-cream" />
                <div class="h-2 w-1/4 animate-pulse rounded-full bg-cream/80" />
            </div>
            <div class="h-6 w-20 animate-pulse rounded-full bg-cream" />
        </div>
        <p class="pt-1 text-center text-xs text-muted">{{ label }}</p>
    </div>
</template>
