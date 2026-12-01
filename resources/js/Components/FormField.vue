<script setup>
defineProps({
    label: { type: String, default: '' },
    for: { type: String, default: null },
    error: { type: String, default: '' },
    hint: { type: String, default: '' },
    required: { type: Boolean, default: false },
});
</script>

<template>
    <div class="space-y-1.5">
        <label v-if="label" :for="$props.for" class="flex items-center gap-1 text-sm font-medium text-ink">
            {{ label }}
            <span v-if="required" class="text-terracotta">*</span>
        </label>
        <slot />
        <p v-if="error" class="text-xs text-red-ink">{{ error }}</p>
        <p v-else-if="hint" class="text-xs text-muted">{{ hint }}</p>
    </div>
</template>
