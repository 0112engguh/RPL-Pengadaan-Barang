<script setup>
defineOptions({ inheritAttrs: false });

defineProps({
    modelValue: { type: [String, Number], default: '' },
    error: { type: String, default: '' },
    options: { type: Array, default: () => [] },
    placeholder: { type: String, default: 'Pilih…' },
});

defineEmits(['update:modelValue']);
</script>

<template>
    <select
        :value="modelValue"
        v-bind="$attrs"
        :class="[
            'h-11 w-full rounded-xl border bg-ivory px-3.5 text-sm text-ink transition focus:border-terracotta focus:ring-2 focus:ring-terracotta/20 focus:outline-none',
            error ? 'border-red-ink/50' : 'border-line',
        ]"
        @change="$emit('update:modelValue', $event.target.value)"
    >
        <option value="">{{ placeholder }}</option>
        <option v-for="option in options" :key="option.value" :value="option.value">
            {{ option.label }}
        </option>
    </select>
</template>
