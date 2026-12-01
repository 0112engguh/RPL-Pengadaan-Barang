<script setup>
import Icon from '@/Components/Icon.vue';

defineProps({
    title: { type: String, default: 'Terjadi kesalahan' },
    message: { type: String, default: 'Data gagal dimuat. Silakan coba lagi.' },
});
</script>

<template>
    <div class="flex flex-col items-center justify-center rounded-2xl border border-red-ink/20 bg-red-soft/60 px-6 py-12 text-center">
        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-ivory text-red-ink">
            <Icon name="alert-triangle" :size="20" />
        </span>
        <h3 class="mt-4 text-xl text-ink">{{ title }}</h3>
        <p class="mt-1.5 max-w-md text-sm text-muted">{{ message }}</p>
        <div v-if="$slots.default" class="mt-5">
            <slot />
        </div>
    </div>
</template>
