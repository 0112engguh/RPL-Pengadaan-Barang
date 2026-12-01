<script setup>
import Icon from '@/Components/Icon.vue';

defineProps({
    modelValue: { type: String, default: '' },
    placeholder: { type: String, default: 'Cari…' },
});

defineEmits(['update:modelValue', 'search']);
</script>

<template>
    <div class="relative">
        <Icon name="search" :size="17" class="pointer-events-none absolute top-1/2 left-3.5 -translate-y-1/2 text-muted" />
        <input
            :value="modelValue"
            type="search"
            :placeholder="placeholder"
            class="h-11 w-full rounded-xl border border-line bg-ivory pr-3 pl-10 text-sm text-ink transition placeholder:text-muted/60 focus:border-terracotta focus:ring-2 focus:ring-terracotta/20 focus:outline-none"
            @input="$emit('update:modelValue', $event.target.value)"
            @keyup.enter="$emit('search')"
        />
    </div>
</template>
