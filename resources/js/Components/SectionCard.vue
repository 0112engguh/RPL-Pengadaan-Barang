<script setup>
defineProps({
    title: { type: String, default: '' },
    subtitle: { type: String, default: '' },
    padded: { type: Boolean, default: true },
    tone: { type: String, default: 'ivory' },
});

const tones = {
    ivory: 'bg-ivory',
    cream: 'bg-cream/60',
    peach: 'bg-peach/50',
    sage: 'bg-sage/70',
};
</script>

<template>
    <section class="overflow-hidden rounded-2xl border border-line paper-shadow" :class="tones[tone] || tones.ivory">
        <header v-if="title || $slots.actions" class="flex flex-wrap items-start justify-between gap-3 border-b border-line/80 px-5 py-4">
            <div>
                <h2 class="text-lg leading-snug text-ink">{{ title }}</h2>
                <p v-if="subtitle" class="mt-0.5 text-xs text-muted">{{ subtitle }}</p>
            </div>
            <div v-if="$slots.actions" class="flex items-center gap-2">
                <slot name="actions" />
            </div>
        </header>
        <div :class="padded ? 'p-5' : ''">
            <slot />
        </div>
    </section>
</template>
