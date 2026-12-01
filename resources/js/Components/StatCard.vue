<script setup>
import { Link } from '@inertiajs/vue3';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    label: { type: String, required: true },
    value: { type: [String, Number], default: 0 },
    hint: { type: String, default: '' },
    icon: { type: String, default: 'file-text' },
    href: { type: String, default: null },
    tone: { type: String, default: 'cream' },
});

const tones = {
    cream: 'bg-ivory',
    peach: 'bg-peach/70',
    sage: 'bg-sage',
    amber: 'bg-amber-soft',
    red: 'bg-red-soft',
};
</script>

<template>
    <component
        :is="href ? Link : 'div'"
        :href="href || undefined"
        class="group block rounded-2xl border border-line p-5 paper-shadow transition hover:border-terracotta/40"
        :class="tones[tone] || tones.cream"
    >
        <div class="flex items-start justify-between gap-3">
            <p class="text-xs font-semibold tracking-[0.06em] text-muted uppercase">{{ label }}</p>
            <span class="flex h-9 w-9 items-center justify-center rounded-xl border border-line/80 bg-ivory/70 text-ink">
                <Icon :name="icon" :size="17" />
            </span>
        </div>
        <p class="mt-4 font-serif text-4xl leading-none text-ink">{{ value }}</p>
        <p v-if="hint" class="mt-2 text-xs text-muted">{{ hint }}</p>
    </component>
</template>
