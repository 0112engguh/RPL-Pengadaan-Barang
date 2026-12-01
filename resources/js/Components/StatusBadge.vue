<script setup>
import { computed } from 'vue';
import { statusLabel, statusTone } from '@/lib/status';

const props = defineProps({
    status: { type: String, default: '' },
    label: { type: String, default: '' },
});

const tones = {
    sage: 'bg-sage text-sage-ink border-sage-ink/15',
    amber: 'bg-amber-soft text-amber-ink border-amber-ink/15',
    red: 'bg-red-soft text-red-ink border-red-ink/15',
    peach: 'bg-peach text-ink border-terracotta/25',
    neutral: 'bg-cream text-muted border-line',
};

const classes = computed(() => tones[statusTone(props.status)] || tones.neutral);
const text = computed(() => props.label || statusLabel(props.status));
</script>

<template>
    <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-[11px] font-semibold whitespace-nowrap" :class="classes">
        <span class="h-1.5 w-1.5 rounded-full bg-current opacity-70" />
        {{ text }}
    </span>
</template>
