<script setup>
import ArtLine from '@/Components/ArtLine.vue';

defineProps({
    title: { type: String, default: 'Belum ada data' },
    message: { type: String, default: '' },
    art: { type: String, default: 'empty' },
    compact: { type: Boolean, default: false },
});
</script>

<template>
    <div class="flex flex-col items-center justify-center px-6 text-center" :class="compact ? 'py-8' : 'py-14'">
        <ArtLine :variant="art" :class="compact ? 'h-24 w-auto' : 'h-36 w-auto'" />
        <h3 class="mt-5 text-xl text-ink">{{ title }}</h3>
        <p v-if="message" class="mt-1.5 max-w-md text-sm text-muted">{{ message }}</p>
        <div v-if="$slots.default" class="mt-5">
            <slot />
        </div>
    </div>
</template>
