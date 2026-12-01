<script setup>
import { Head, Link } from '@inertiajs/vue3';
import Icon from '@/Components/Icon.vue';

defineProps({
    title: { type: String, required: true },
    subtitle: { type: String, default: '' },
    eyebrow: { type: String, default: '' },
    back: { type: String, default: null },
});
</script>

<template>
    <Head :title="title" />
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <Link v-if="back" :href="back" class="mb-3 inline-flex items-center gap-1.5 text-xs font-medium text-muted transition hover:text-ink">
                <Icon name="arrow-left" :size="14" />
                Kembali
            </Link>
            <p v-if="eyebrow" class="mb-1.5 text-[11px] font-semibold tracking-[0.14em] text-terracotta uppercase">{{ eyebrow }}</p>
            <h1 class="text-2xl leading-tight text-ink [overflow-wrap:anywhere] sm:text-[2.1rem]">{{ title }}</h1>
            <p v-if="subtitle" class="mt-2 max-w-2xl text-sm leading-relaxed text-muted">{{ subtitle }}</p>
        </div>
        <div v-if="$slots.actions" class="flex flex-wrap items-center gap-2.5">
            <slot name="actions" />
        </div>
    </div>
</template>
