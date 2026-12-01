<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    href: { type: String, default: null },
    method: { type: String, default: null },
    as: { type: String, default: null },
    variant: { type: String, default: 'primary' },
    size: { type: String, default: 'md' },
    type: { type: String, default: 'button' },
    disabled: { type: Boolean, default: false },
    block: { type: Boolean, default: false },
});

const variants = {
    primary: 'border border-ink bg-ink text-ivory hover:bg-ink/90',
    secondary: 'border border-line bg-ivory text-ink hover:border-terracotta/60 hover:bg-peach/40',
    ghost: 'border border-transparent text-muted hover:bg-peach/50 hover:text-ink',
    danger: 'border border-red-ink/20 bg-red-soft text-red-ink hover:bg-red-soft/70',
    terracotta: 'border border-terracotta bg-terracotta text-ivory hover:bg-terracotta/90',
    sage: 'border border-sage-ink/20 bg-sage text-sage-ink hover:bg-sage/70',
};

const sizes = {
    sm: 'px-3 py-1.5 text-xs',
    md: 'px-4 py-2.5 text-sm',
    lg: 'px-5 py-3 text-sm',
};

const classes = computed(() => [
    'inline-flex items-center justify-center gap-2 rounded-xl font-medium transition-colors disabled:cursor-not-allowed disabled:opacity-50',
    variants[props.variant] || variants.primary,
    sizes[props.size] || sizes.md,
    props.block ? 'w-full' : '',
]);
</script>

<template>
    <Link
        v-if="href"
        :href="href"
        :method="method || undefined"
        :as="method ? as || 'button' : undefined"
        :class="classes"
        preserve-scroll
    >
        <slot />
    </Link>
    <button v-else :type="type" :disabled="disabled" :class="classes">
        <slot />
    </button>
</template>
