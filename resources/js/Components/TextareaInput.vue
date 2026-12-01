<script setup>
defineOptions({ inheritAttrs: false });

defineProps({
    modelValue: { type: String, default: '' },
    error: { type: String, default: '' },
});

defineEmits(['update:modelValue']);
</script>

<template>
    <textarea
        :value="modelValue"
        v-bind="$attrs"
        :class="[
            'min-h-24 w-full rounded-xl border bg-ivory px-3.5 py-2.5 text-sm text-ink transition placeholder:text-muted/60 focus:border-terracotta focus:ring-2 focus:ring-terracotta/20 focus:outline-none',
            error ? 'border-red-ink/50' : 'border-line',
        ]"
        @input="$emit('update:modelValue', $event.target.value)"
    ></textarea>
</template>
